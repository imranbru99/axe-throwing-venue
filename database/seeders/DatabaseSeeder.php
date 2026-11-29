<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(615) 555-0173',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@timberthrowsocial.example'],
            [
                'name' => 'Drew Lang',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0173',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coaches@timberthrowsocial.example'],
            [
                'name' => 'Casey Boone',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0173',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberthrow Social',
            'company_phone' => '(615) 555-0173',
            'company_email' => 'hello@timberthrowsocial.example',
            'whatsapp' => '16155550173',
            'service_area' => 'Nashville, Franklin, Murfreesboro & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Open Lane (Hour)', 'sku' => 'AXE-LANE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Private Party Block', 'sku' => 'AXE-PRIV', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'League Team Fee', 'sku' => 'AXE-LEAG', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Coaching Clinic', 'sku' => 'AXE-COACH', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Mobile Target Day', 'sku' => 'AXE-MOB', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 900, 'stock_qty' => 999],
            ['name' => 'Throwing Axe Pair', 'sku' => 'INV-AXE', 'category' => 'inventory', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Target Face Replacement', 'sku' => 'INV-FACE', 'category' => 'inventory', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Corporate Challenge', 'sku' => 'AXE-CORP', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 720, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hunter Cole', 'email' => 'hunter.cole@example.com', 'phone' => '(615) 555-7701', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '900 Division St'],
            ['name' => 'Amber Lee', 'email' => 'amber@musiccityhr.example', 'phone' => '(615) 555-7710', 'company' => 'Music City HR Club', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37219', 'address' => '414 Union St'],
            ['name' => 'Ty Brooks', 'email' => 'ops@franklinmakers.example', 'phone' => '(615) 555-7799', 'company' => 'Franklin Makers Meetup', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '233 Public Sq'],
            ['name' => 'Gina Park', 'email' => 'gina.park@example.com', 'phone' => '(615) 555-7188', 'company' => null, 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '120 E Main St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@rivergroup.example', 'phone' => '(615) 555-7177', 'company' => 'River Group Outing', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37201', 'address' => '150 3rd Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Lane session - Hunter Cole', 'service_type' => 'lane', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 1, 'title' => 'Corporate - Music City HR', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Private party - Franklin Makers', 'service_type' => 'party', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Clinic - Gina Park', 'service_type' => 'coach', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 160, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'League - River Group', 'service_type' => 'league', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 240, 'final_amount' => 240],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Timberthrow ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Lane booking - Hunter Cole'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'lane',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate challenge - Music City HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'corporate',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Timberthrow Runs a Safety Briefing',
                'excerpt' => 'Waivers, stance, and lane cues.',
                'cover' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Every session starts with coach-led safety before the first throw.',
            ],
            [
                'title' => 'Building a League That People Finish',
                'excerpt' => 'Standings and make-up weeks matter.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => 'We keep scores visible so rivalries stay friendly and fair.',
            ],
            [
                'title' => 'When to Book a Mobile Target',
                'excerpt' => 'Offsite events need delivery time.',
                'cover' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Mobile targets schedule setup windows before guests arrive.',
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Guest forgot closed-toe shoes', 'body' => "1. Offer venue loaner shoes if available.
2. Otherwise reschedule.
3. Do not allow open-toe throws.
4. Note the change on the Timberthrow booking."],
            ['category' => 'issues', 'title' => 'Axe edge dull mid-shift', 'body' => "Rotate to spare inventory axes and schedule sharpening."],
            ['category' => 'guides', 'title' => 'Prep for a private party', 'body' => "1. Confirm headcount.
2. Collect waivers early.
3. Arrive 15 minutes early.
4. Assign a group captain."],
            ['category' => 'guides', 'title' => 'From briefing to final score', 'body' => "Check in.
Brief.
Throw.
Score.
Return axes.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create lane bookings.
3. Track axe inventory.
4. Schedule leagues.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: lanes, inventory, invoices, scheduling.
Staff: briefing and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Guest cannot find waiver link', 'body' => "Resend the booking email and confirm the correct party record."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}