<?php

namespace Tests\Browser\App\Admin\Lesson;

use App\Enums\Role;
use App\Models\Lesson;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\AdminFrontendDuskTestCase;

/**
 * @group admin
 */
class LessonTest extends AdminFrontendDuskTestCase
{
    public function test_lesson(): void
    {
        User::factory(1)
            ->state(['email' => 'admin@codenteq.com'])
            ->state(['role' => Role::Admin])
            ->create();

        $lesson = Lesson::factory()->make();

        $this->browse(function (Browser $browser) use ($lesson) {
            $browser->visit('/auth/login')
                ->waitFor('#email')
                ->type('#email', 'admin@codenteq.com')
                ->type('#password', 'password')
                ->storeConsoleLog('auth')
                ->screenshot('auth')
                ->pressAndWaitFor('Giriş yap', 10)
                ->waitForLocation('/');

            $browser->clickLink('Dersler')
                ->storeConsoleLog('lessons.index')
                ->screenshot('lessons/index')
                ->waitForLocation('/lessons', 3);

            $browser->press('Oluştur')
                ->waitForLocation('/lessons/create', 3)
                ->type('input[name="name"]', $lesson->name)
                ->waitFor('select[name="language_id"] option[value="'.$lesson->language_id.'"]', 10)
                ->select('select[name="language_id"]', $lesson->language_id)
                ->waitFor('select[name="category_id"] option[value="'.$lesson->category_id.'"]', 10)
                ->select('select[name="category_id"]', $lesson->category_id);

            $browser->script("document.querySelector('.ql-editor > p').innerHTML = '".$lesson->content."';");

            $browser->screenshot('lessons/create')
                ->press('Kaydet')
                ->pause(3000)
                ->assertSeeIn('table', $lesson->name)
                ->storeConsoleLog('lessons.last')
                ->screenshot('lessons/create.index');

            $browser->click('table > tbody > tr:first-child > td > div > a')
                ->pause('1000')
                ->type('input[name="name"]', 'Updated '.$lesson->name)
                ->press('Kaydet')
                ->screenshot('lessons/edit')
                ->back()
                ->pause(3000)
                ->waitForText('Updated', 10)
                ->assertSeeIn('table', 'Updated')
                ->storeConsoleLog('lessons.edit')
                ->screenshot('lessons/edit.index');

            $browser->press('table > tbody > tr:first-child > td > div > button:nth-child(3)')
                ->acceptDialog()
                ->pause(3000)
                ->assertDontSeeIn('table', 'Updated')
                ->storeConsoleLog('lessons.delete')
                ->screenshot('lessons/delete');
        });
    }
}
