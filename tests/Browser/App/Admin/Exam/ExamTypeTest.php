<?php

namespace Tests\Browser\App\Admin\Exam;

use App\Enums\Role;
use App\Models\ExamType;
use App\Models\QuestionCategory;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\AdminFrontendDuskTestCase;

/**
 * @group admin
 */
class ExamTypeTest extends AdminFrontendDuskTestCase
{
    public function test_exam_type(): void
    {
        User::factory(1)
            ->state(['email' => 'admin@codenteq.com'])
            ->state(['role' => Role::Admin])
            ->create();

        $examType = ExamType::factory()->make();
        $questionCategory = QuestionCategory::factory(5)->create();

        $this->browse(function (Browser $browser) use ($examType, $questionCategory) {
            $browser->visit('/auth/login')
                ->waitFor('#email')
                ->type('#email', 'admin@codenteq.com')
                ->type('#password', 'password')
                ->storeConsoleLog('auth')
                ->screenshot('auth')
                ->pressAndWaitFor('Giriş yap', 10)
                ->waitForLocation('/');

            $browser->clickLink('İmtihanlar')
                ->storeConsoleLog('exam-types.index')
                ->screenshot('exam-types/index')
                ->waitForLocation('/exams', 3);

            $browser->press('Oluştur')
                ->waitFor('input[name="name"]', 3)
                ->type('input[name="name"]', $examType->name)
                ->waitFor('select[name="language_id"] option[value="'.$examType->language_id.'"]', 10)
                ->select('select[name="language_id"]', $examType->language_id)
                ->waitFor('input[id="category-'.$questionCategory->first()->id.'"]', 10)
                ->check('input[id="category-'.$questionCategory->first()->id.'"]')
                ->check('input[id="category-'.$questionCategory->last()->id.'"]')
                ->screenshot('exam-types/create')
                ->press('Kaydet')
                ->pause(3000)
                ->assertSeeIn('table', $examType->name)
                ->storeConsoleLog('exam-types.last')
                ->screenshot('exam-types/create.index');

            $browser->click('table > tbody > tr:first-child > td > div > a')
                ->waitFor('input[name="name"]')
                ->pause(1500)
                ->type('input[name="name"]', 'Updated '.$examType->name)
                ->waitFor('select[name="language_id"] option[value="'.$examType->language_id.'"]', 10)
                ->select('select[name="language_id"]', $examType->language_id)
                ->waitFor('input[id="category-'.$questionCategory->get(2)->id.'"]', 10)
                ->check('input[id="category-'.$questionCategory->get(2)->id.'"]')
                ->press('Kaydet')
                ->pause(2000)
                ->screenshot('exam-types/edit')
                ->back()
                ->pause(3000)
                ->waitForText('Updated ', 10)
                ->assertSeeIn('table', 'Updated')
                ->storeConsoleLog('exam-types.edit')
                ->screenshot('exam-types/edit.index');

            $browser->press('table > tbody > tr:first-child > td > div > button')
                ->acceptDialog()
                ->pause(1000)
                ->assertDontSeeIn('table', 'Updated')
                ->storeConsoleLog('exam-types.delete')
                ->screenshot('exam-types/delete.index');
        });
    }
}
