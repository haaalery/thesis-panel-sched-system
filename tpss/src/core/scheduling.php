<?php
/*
 * File: src/core/scheduling.php
 * Description: Holds the core logic for finding common schedule slots.
 */

/**
 * Finds common 2-hour slots where all panelists and a room are free.
 *
 * @param PDO $pdo The database connection.
 * @param int $defense_id The ID of the defense to schedule.
 * @param int $duration_minutes The duration of the defense (e.g., 120 for 2 hours).
 * @return array An array of suggested [start_time, end_time, room_id, room_name].
 */
function findCommonSlots($pdo, $defense_id, $duration_minutes = 120) {
    
    try {
        // 1. Get all faculty IDs for this defense
        $sql_faculty = "SELECT faculty_id FROM panel_members WHERE defense_id = ?";
        $stmt_faculty = $pdo->prepare($sql_faculty);
        $stmt_faculty->execute([$defense_id]);
        $faculty_ids = $stmt_faculty->fetchAll(PDO::FETCH_COLUMN);

        if (empty($faculty_ids)) {
            return []; // No faculty, no slots
        }

        // 2. Get all available rooms
        $sql_rooms = "SELECT id, name FROM rooms";
        $all_rooms = $pdo->query($sql_rooms)->fetchAll();
        if (empty($all_rooms)) {
            return []; // No rooms, no slots
        }

        // 3. Get all availability slots for ALL required faculty
        // This is a bit advanced: it uses a placeholder (?) for each faculty ID
        $placeholders = implode(',', array_fill(0, count($faculty_ids), '?'));
        $sql_avail = "SELECT faculty_id, start_time, end_time 
                      FROM faculty_availability 
                      WHERE faculty_id IN ($placeholders)
                      AND start_time > NOW() -- Only find future slots
                      ORDER BY start_time ASC";
        
        $stmt_avail = $pdo->prepare($sql_avail);
        $stmt_avail->execute($faculty_ids);
        $all_slots = $stmt_avail->fetchAll();

        // 4. Group slots by faculty ID
        $faculty_slots = [];
        foreach ($all_slots as $slot) {
            $faculty_slots[$slot['faculty_id']][] = [
                'start' => new DateTime($slot['start_time']),
                'end' => new DateTime($slot['end_time'])
            ];
        }
        
        // 5. Check if we have availability for *everyone*
        if (count($faculty_slots) < count($faculty_ids)) {
            return []; // Not all faculty have set their availability
        }
        
        // 6. --- The Core Logic: Find Intersections ---
        
        // Start with the first faculty's slots as the potential "common" slots
        $common_slots = array_shift($faculty_slots); 
        
        // Loop through the rest of the faculty and "intersect" their slots
        foreach ($faculty_slots as $faculty_id => $slots) {
            $new_common_slots = [];
            foreach ($common_slots as $common) {
                foreach ($slots as $slot) {
                    // Find the latest start time and earliest end time
                    $intersect_start = max($common['start'], $slot['start']);
                    $intersect_end = min($common['end'], $slot['end']);

                    // Check if it's a valid, long-enough slot
                    if ($intersect_start < $intersect_end) {
                        $diff = $intersect_end->getTimestamp() - $intersect_start->getTimestamp();
                        if ($diff >= ($duration_minutes * 60)) {
                            $new_common_slots[] = ['start' => $intersect_start, 'end' => $intersect_end];
                        }
                    }
                }
            }
            $common_slots = $new_common_slots; // The new, smaller set of common slots
        }
        
        // 7. --- Now, check for Room and Defense conflicts ---
        // At this point, $common_slots has times *all faculty* are free.
        // We also need to check if a *room* is free and no one is in *another defense*.
        
        $sql_conflicts = "SELECT 1 FROM defenses 
                          WHERE status = 'scheduled' 
                          AND (room_id = ? OR id IN (SELECT defense_id FROM panel_members WHERE faculty_id IN ($placeholders)))
                          AND scheduled_time < ? AND DATE_ADD(scheduled_time, INTERVAL $duration_minutes MINUTE) > ?";
        
        $stmt_conflicts = $pdo->prepare($sql_conflicts);
        
        $final_suggestions = [];
        $interval = new DateInterval("PT{$duration_minutes}M");

        foreach ($common_slots as $slot) {
            // We can only schedule on the hour or half-hour
            // This is a simplification. A real system might check every 15 min.
            
            $current_time = clone $slot['start'];
            
            // Round up to the next 30-minute mark
            $minutes = $current_time->format('i');
            if ($minutes != "00" && $minutes != "30") {
                $rounded_minutes = $minutes < 30 ? 30 : 60;
                $current_time->setTime($current_time->format('H'), $rounded_minutes, 0);
            }
            
            $slot_end_time = clone $slot['end'];

            // Iterate through the slot in 30-minute steps
            while (clone $current_time < $slot_end_time) {
                $end_of_slot = (clone $current_time)->add($interval);
                if ($end_of_slot > $slot_end_time) {
                    break; // This 2-hour slot goes past when someone is free
                }

                $start_str = $current_time->format('Y-m-d H:i:s');
                $end_str = $end_of_slot->format('Y-m-d H:i:s');
                
                // Now, check if a room is free at this *specific* time
                foreach ($all_rooms as $room) {
                    $conflict_params = array_merge([$room['id']], $faculty_ids, [$end_str, $start_str]);
                    $stmt_conflicts->execute($conflict_params);
                    
                    if ($stmt_conflicts->fetchColumn() === false) {
                        // NO CONFLICT! We found a slot!
                        $final_suggestions[] = [
                            'start_time' => $current_time->format('Y-m-d\TH:i'), // HTML datetime-local format
                            'end_time' => $end_of_slot->format('Y-m-d\TH:i'),
                            'start_display' => $current_time->format('M j, Y - g:i A'),
                            'room_id' => $room['id'],
                            'room_name' => $room['name']
                        ];
                        // Found a room, no need to check other rooms for this time
                        break; 
                    }
                }
                // Check the next 30-minute increment
                $current_time->add(new DateInterval('PT30M'));
            }
        }
        
        return $final_suggestions;

    } catch (PDOException $e) {
        // error_log($e->getMessage());
        return ['error' => $e->getMessage()]; // Return error
    }
}
?>