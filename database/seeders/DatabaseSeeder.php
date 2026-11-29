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
                'phone' => '(707) 555-3502',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@thermkeel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(707) 555-3502',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tours@thermkeel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(707) 555-3502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Thermkeel Hot Spring Routes',
            'company_phone' => '(707) 555-3502',
            'company_email' => 'hello@thermkeel.example',
            'whatsapp' => '17075553502',
            'service_area' => 'Calistoga, Napa Valley & U.S. hot spring tour corridors',
            'tax_rate' => '8.625',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Soak Brief', 'sku' => 'TK-BRIEF', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Pool Match Desk', 'sku' => 'TK-POOL', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 430, 'stock_qty' => 999],
            ['name' => 'Mineral Stack', 'sku' => 'TK-MIN', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'TK-KIT', 'category' => 'service', 'unit_cost' => 34, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'TK-XFER', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Hot Spring Credit Pack', 'sku' => 'TK-SOAK', 'category' => 'supplies', 'unit_cost' => 58, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Private Planner Add-On', 'sku' => 'TK-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'TK-SUP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 110, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(707) 555-3901', 'company' => null, 'city' => 'Calistoga', 'state' => 'CA', 'zip' => '94515', 'address' => '1458 Lincoln Ave'],
            ['name' => 'Robert Hale', 'email' => 'robert@napasoak.example', 'phone' => '(707) 555-3910', 'company' => 'Napa Soak Collective', 'city' => 'St. Helena', 'state' => 'CA', 'zip' => '94574', 'address' => '100 Main St'],
            ['name' => 'Patricia Chen', 'email' => 'ops@yountvilleserve.example', 'phone' => '(707) 555-3999', 'company' => 'Yountville Serve Collective', 'city' => 'Yountville', 'state' => 'CA', 'zip' => '94599', 'address' => '200 Washington St'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(707) 555-3188', 'company' => null, 'city' => 'Santa Rosa', 'state' => 'CA', 'zip' => '95401', 'address' => '222 4th St'],
            ['name' => 'Margaret Brooks', 'email' => 'margaret@thermkeelnet.example', 'phone' => '(707) 555-3177', 'company' => 'Thermkeel Network', 'city' => 'Calistoga', 'state' => 'CA', 'zip' => '94515', 'address' => '300 Washington St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 240],
            ['customer' => 1, 'title' => 'Pool - Napa Soak', 'service_type' => 'pool', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 430],
            ['customer' => 2, 'title' => 'Mineral - Yountville Serve', 'service_type' => 'mineral', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 190],
            ['customer' => 3, 'title' => 'Kit - Ortiz', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Transfer - Thermkeel Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 145, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Thermkeel ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.625/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.625/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.625/100), 2) : 0,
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
            ['title' => 'Brief - Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pool - Napa Soak'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pool',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Soak Briefs Need Pool Windows on Day One',
                'excerpt' => 'A vague spring list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80',
                'body' => "Thermkeel keeps mineral holds and kit counts on one Calistoga board.",
            ],
            [
                'title' => 'Mineral Stacks Fail Without Weather Backups',
                'excerpt' => 'A pin alone is not a soak plan.',
                'cover' => 'https://images.unsplash.com/photo-1516483638261-f4dbaf036cab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Mineral jobs attach soak notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose towel counts.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per tour.",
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
            ['category' => 'issues', 'title' => 'Pool cancelled after mineral days locked', 'body' => "Open the pool desk, hold mineral days, then update the tour with alternate springs."],
            ['category' => 'issues', 'title' => 'Kit short mid-circuit', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First hot spring brief checklist', 'body' => "1. List springs and dates.
2. Note pool preferences.
3. Share mineral windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last mineral evening', 'body' => "Brief.
Pool match.
Mineral stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create hot spring tours.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open tours, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
