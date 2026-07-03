<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class SampleQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            'The instructor demonstrates mastery of the subject matter.',
            'The instructor presents lessons in a clear and organized manner.',
            'The instructor uses teaching methods that help me learn effectively.',
            'The instructor encourages student participation and questions.',
            'The instructor provides helpful feedback on assignments and assessments.',
            'The instructor is available during office hours or for consultation.',
            'The instructor treats all students with respect and fairness.',
            'The instructor manages class time effectively.',
            'The instructor uses technology and resources appropriately in teaching.',
            'Overall, I would rate this instructor\'s teaching effectiveness as:',
        ];

        foreach ($questions as $questionText) {
            Question::firstOrCreate(
                ['text' => $questionText],
                ['active' => true]
            );
        }
    }
}
