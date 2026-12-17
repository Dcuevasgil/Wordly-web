<?php


namespace Database\Seeders\Modules\Learning;

use Illuminate\Database\Seeder;
use App\Modules\Learning\Models\Language;
use App\Modules\Learning\Models\Word;

class WordsSeeder extends Seeder {


    public function run(): void {

        $originId = Language::where('code', 'en')->value('id_languages');
        $targetId = Language::where('code', 'es')->value('id_languages');

        if (!$originId || !$targetId) {
            throw new \RuntimeException('Languages "en" and "es" must be seeded first.');
        }

                $words = [
            // Basic
            [
                'text' => 'house', 
                'translation' => 'casa', 
                'example' => 'I live in a small house.', 
                'level' => 'basic'
            ],
            [
                'text' => 'car', 
                'translation' => 'coche', 
                'example' => 'My car is very old.', 
                'level' => 'basic'
            ],
            [
                'text' => 'dog', 
                'translation' => 'perro', 
                'example' => 'The dog is sleeping.', 
                'level' => 'basic'
            ],
            [
                'text' => 'cat', 
                'translation' => 'gato', 
                'example' => 'The cat is on the table.', 
                'level' => 'basic'
            ],
            [
                'text' => 'book', 
                'translation' => 'libro', 
                'example' => 'I read a book every week.', 
                'level' => 'basic'
            ],
            [
                'text' => 'water', 
                'translation' => 'agua', 
                'example' => 'I drink water every morning.', 
                'level' => 'basic'
            ],
            [
                'text' => 'food', 
                'translation' => 'comida', 
                'example' => 'The food is on the table.', 
                'level' => 'basic'
            ],
            [
                'text' => 'sun', 
                'translation' => 'sol', 
                'example' => 'The sun is very bright today.', 
                'level' => 'basic'
            ],
            [
                'text' => 'moon', 
                'translation' => 'luna', 
                'example' => 'The moon is full tonight.', 
                'level' => 'basic'
            ],
            [
                'text' => 'tree', 
                'translation' => 'árbol', 
                'example' => 'There is a tree in the garden.', 
                'level' => 'basic'
            ],
            [
                'text' => 'run', 
                'translation' => 'correr', 
                'example' => 'I run every morning.', 
                'level' => 'basic'
            ],
            [
                'text' => 'walk', 
                'translation' => 'caminar', 
                'example' => 'We walk to school together.', 
                'level' => 'basic'
            ],
            [
                'text' => 'eat', 
                'translation' => 'comer', 
                'example' => 'They eat dinner at eight.', 
                'level' => 'basic'
            ],
            [
                'text' => 'drink', 
                'translation' => 'beber', 
                'example' => 'She likes to drink tea.', 
                'level' => 'basic'
            ],
            [
                'text' => 'sleep', 
                'translation' => 'dormir', 
                'example' => 'I sleep eight hours a night.', 
                'level' => 'basic'
            ],
            [
                'text' => 'write', 
                'translation' => 'escribir', 
                'example' => 'He writes letters to his family.', 
                'level' => 'basic'
            ],
            [
                'text' => 'read', 
                'translation' => 'leer', 
                'example' => 'She reads before going to bed.', 
                'level' => 'basic'
            ],
            [
                'text' => 'speak', 
                'translation' => 'hablar', 
                'example' => 'I speak two languages.', 
                'level' => 'basic'
            ],
            [
                'text' => 'listen', 
                'translation' => 'escuchar', 
                'example' => 'They listen to music every day.', 
                'level' => 'basic'
            ],
            [
                'text' => 'learn', 
                'translation' => 'aprender', 
                'example' => 'We learn something new every day.', 
                'level' => 'basic'
            ],

            // Intermediate
            [
                'text' => 'achieve', 
                'translation' => 'lograr', 
                'example' => 'She worked hard to achieve her goals.', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'appointment', 
                'translation' => 'cita', 
                'example' => "I have a doctor's appointment tomorrow.", 
                'level' => 'intermediate'
            ],
            [
                'text' => 'borrow', 
                'translation' => 'pedir prestado', 
                'example' => 'Can I borrow your pen?', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'improve', 
                'translation' => 'mejorar', 
                'example' => 'I want to improve my English.', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'journey', 
                'translation' => 'viaje', 
                'example' => 'The journey took three hours.', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'complain', 
                'translation' => 'quejarse', 
                'example' => 'He always complains about the weather.', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'crowded', 
                'translation' => 'abarrotado', 
                'example' => 'The train was very crowded this morning.', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'skill', 
                'translation' => 'habilidad', 
                'example' => 'Cooking is a useful skill.', 
                'level' => 'intermediate'
            ],
            [
                'text' => 'afford', 
                'translation' => 'permitirse', 
                'example' => "I can't afford a new car.", 
                'level' => 'intermediate'
            ],
            [
                'text' => 'realise', 
                'translation' => 'darse cuenta', 
                'example' => "I didn't realise it was so late.", 
                'level' => 'intermediate'
            ],

            // Advanced
            [
                'text' => 'thrive', 
                'translation' => 'prosperar', 
                'example' => 'Some plants thrive in dry conditions.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'reluctant', 
                'translation' => 'reacio', 
                'example' => 'She was reluctant to accept the offer.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'undermine', 
                'translation' => 'socavar', 
                'example' => 'Constant criticism can undermine your confidence.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'outcome', 
                'translation' => 'resultado', 
                'example' => 'Nobody could predict the outcome of the election.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'cumbersome', 
                'translation' => 'engorroso', 
                'example' => 'The old system was slow and cumbersome.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'acknowledge', 
                'translation' => 'reconocer', 
                'example' => 'He acknowledged that he had made a mistake.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'feasible', 
                'translation' => 'viable', 
                'example' => 'The plan is not financially feasible.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'scrutiny', 
                'translation' => 'escrutinio', 
                'example' => 'The decision came under close scrutiny.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'endorse', 
                'translation' => 'respaldar', 
                'example' => 'The minister endorsed the new policy.', 
                'level' => 'advanced'
            ],
            [
                'text' => 'nuance', 
                'translation' => 'matiz', 
                'example' => 'Translations often lose the nuances of the original.', 
                'level' => 'advanced'
            ],
        ];

        foreach ($words as $item) {
            
            $word = Word::updateOrCreate(
                [
                    'text' => $item['text'],
                    'origin_language_id' => $originId,
                ],
                [
                    'difficult' => 1,
                    'level' => $item['level']
                ]
            );

            $word->translations()->updateOrCreate(
                [
                    'target_language_id' => $targetId,
                ],
                [
                    'translation' => $item['translation'],
                    'example' => $item['example'],
                ]
            );
        }
    }

}
