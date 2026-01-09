<?php

namespace Database\Seeders;

use App\Models\Form;
use App\FormBuilder\FieldTypes;
use Illuminate\Database\Seeder;

class SampleFormSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample form with multi-page structure
        Form::create([
            'name' => 'Alumni Tracer Study',
            'description' => 'Survey untuk melacak karir alumni setelah lulus',
            'is_active' => true,
            'schema_version' => 1,
            'schema' => [
                'type' => 'default',
                'schemaVersion' => 1,
                'components' => [
                    // Page 1: Intro & Data Pribadi
                    [
                        'id' => 'Page_1',
                        'type' => 'page',
                        'label' => 'Data Pribadi',
                        'components' => [
                             // Intro text
                            [
                                'id' => 'Field_intro',
                                'type' => 'text',
                                'text' => '# Alumni Tracer Study

Mohon isi survey ini untuk membantu kami melacak perkembangan karir alumni.',
                            ],
                            // Data Pribadi Section
                            [
                                'id' => 'Section_personal',
                                'type' => 'group',
                                'label' => 'Data Pribadi',
                                'components' => [
                                    [
                                        'id' => 'Field_name',
                                        'type' => 'textfield',
                                        'key' => 'name',
                                        'label' => 'Nama Lengkap',
                                        'description' => 'Masukkan nama lengkap Anda',
                                        'validate' => ['required' => true],
                                    ],
                                    [
                                        'id' => 'Field_email',
                                        'type' => 'email',
                                        'key' => 'email',
                                        'label' => 'Email',
                                        'description' => 'Email aktif untuk korespondensi',
                                        'validate' => ['required' => true],
                                    ],
                                    [
                                        'id' => 'Field_gradYear',
                                        'type' => 'select',
                                        'key' => 'graduationYear',
                                        'label' => 'Tahun Lulus',
                                        'validate' => ['required' => true],
                                        'values' => [
                                            ['label' => '2024', 'value' => '2024'],
                                            ['label' => '2023', 'value' => '2023'],
                                            ['label' => '2022', 'value' => '2022'],
                                            ['label' => '2021', 'value' => '2021'],
                                            ['label' => '2020', 'value' => '2020'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    
                    // Page 2: Status Pekerjaan
                    [
                        'id' => 'Page_2',
                        'type' => 'page',
                        'label' => 'Pekerjaan',
                        'components' => [
                            [
                                'id' => 'Section_employment',
                                'type' => 'group',
                                'label' => 'Status Pekerjaan',
                                'components' => [
                                    [
                                        'id' => 'Field_status',
                                        'type' => 'radio',
                                        'key' => 'employmentStatus',
                                        'label' => 'Status Saat Ini',
                                        'validate' => ['required' => true],
                                        'values' => [
                                            ['label' => 'Bekerja', 'value' => 'employed'],
                                            ['label' => 'Wiraswasta', 'value' => 'entrepreneur'],
                                            ['label' => 'Melanjutkan Studi', 'value' => 'studying'],
                                            ['label' => 'Mencari Pekerjaan', 'value' => 'seeking'],
                                        ],
                                    ],
                                    [
                                        'id' => 'Field_company',
                                        'type' => 'textfield',
                                        'key' => 'company',
                                        'label' => 'Nama Perusahaan/Instansi',
                                        'conditional' => [
                                            'hide' => "employmentStatus != 'employed'",
                                        ],
                                    ],
                                    [
                                        'id' => 'Field_salary',
                                        'type' => 'select',
                                        'key' => 'salaryRange',
                                        'label' => 'Kisaran Gaji',
                                        'conditional' => [
                                            'hide' => "employmentStatus != 'employed'",
                                        ],
                                        'values' => [
                                            ['label' => '< 5 Juta', 'value' => 'under5'],
                                            ['label' => '5-10 Juta', 'value' => '5to10'],
                                            ['label' => '10-15 Juta', 'value' => '10to15'],
                                            ['label' => '> 15 Juta', 'value' => 'above15'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    
                    // Page 3: Keahlian
                    [
                        'id' => 'Page_3',
                        'type' => 'page',
                        'label' => 'Keahlian',
                        'components' => [
                            [
                                'id' => 'Section_skills',
                                'type' => 'group',
                                'label' => 'Keahlian',
                                'components' => [
                                    [
                                        'id' => 'Field_skills',
                                        'type' => 'checklist',
                                        'key' => 'skills',
                                        'label' => 'Keahlian yang Anda Miliki',
                                        'description' => 'Pilih semua yang sesuai',
                                        'values' => [
                                            ['label' => 'Programming', 'value' => 'programming'],
                                            ['label' => 'Data Analysis', 'value' => 'data_analysis'],
                                            ['label' => 'Project Management', 'value' => 'project_management'],
                                            ['label' => 'UI/UX Design', 'value' => 'uiux'],
                                            ['label' => 'Networking', 'value' => 'networking'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    
                    // Page 4: Feedback
                    [
                        'id' => 'Page_4',
                        'type' => 'page',
                        'label' => 'Saran',
                        'components' => [
                            [
                                'id' => 'Section_feedback',
                                'type' => 'group',
                                'label' => 'Saran dan Masukan',
                                'components' => [
                                    [
                                        'id' => 'Field_feedback',
                                        'type' => 'textarea',
                                        'key' => 'feedback',
                                        'label' => 'Masukan untuk Kampus',
                                        'description' => 'Berikan saran untuk pengembangan kampus',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
