<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChatbotIntent;

class ChatbotIntentSeeder extends Seeder
{
    public function run(): void
    {
        ChatbotIntent::insert([

            [
                "intent" => "vacation_approval",
                "patterns" => json_encode([
                    "who approve vacation",
                    "vacation approval",
                    "approve vacation",
                    "who approves ssiap1 vacation",
                    "vacation ssiap1",
                    "vacation ssiap2"
                ]),
                "answer" => "Vacation approval rules: SSIAP2 approves SSIAP1 vacations. SSIAP3 approves SSIAP2 vacations and all vacations for critical sites.",
                "created_at" => now(),
                "updated_at" => now()
            ],

            [
                "intent" => "incident_reporting",
                "patterns" => json_encode([
                    "report incident",
                    "create incident",
                    "how to report incident",
                    "incident procedure",
                    "incident declaration"
                ]),
                "answer" => "To report an incident: go to Incidents page → click Create Incident → fill type, location, urgency, description → submit. SSIAP2 validates then SSIAP3 approves.",
                "created_at" => now(),
                "updated_at" => now()
            ],

            [
                "intent" => "attendance_policy",
                "patterns" => json_encode([
                    "presence",
                    "attendance",
                    "confirm presence",
                    "shift presence",
                    "late to shift",
                    "absent"
                ]),
                "answer" => "Attendance policy: Employees must confirm presence within 15 minutes after shift start. If not confirmed, system marks Absent. SSIAP2 can assign replacement for SSIAP1. SSIAP3 assigns replacement for SSIAP2.",
                "created_at" => now(),
                "updated_at" => now()
            ],

            [
                "intent" => "equipment_maintenance",
                "patterns" => json_encode([
                    "maintenance",
                    "equipment check",
                    "fire extinguisher",
                    "extinguisher expired",
                    "monthly check"
                ]),
                "answer" => "Equipment maintenance: Fire extinguishers must be checked monthly. If expired, create a maintenance report. SSIAP2 creates tasks, SSIAP3 validates completion.",
                "created_at" => now(),
                "updated_at" => now()
            ],

            [
                "intent" => "shift_rules",
                "patterns" => json_encode([
                    "shift rules",
                    "shift policy",
                    "working hours",
                    "shift schedule",
                    "change shift"
                ]),
                "answer" => "Shift rules: Employees must follow their assigned schedule. Any shift change request must be validated by SSIAP2 and approved by SSIAP3.",
                "created_at" => now(),
                "updated_at" => now()
            ],

        ]);
    }
}
