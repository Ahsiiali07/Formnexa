<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class DecemberToolsTest extends TestCase {
 use RefreshDatabase;
 public function test_new_tools_render_and_text_preview_uses_parser_output(): void {
  $this->get('/notice-period-calculator')->assertOk()->assertSee('notice-form')->assertSee('Working days');
  $this->get('/resume-pdf-compressor')->assertOk()->assertSee('optimizeResumePdf')->assertSee('20 MB');
  $text="Amina Example\namina@example.com\nWork Experience\nDeveloper 2022-2026\nBuilt reporting tools.\nEducation\nBS Computing\nSkills\nPHP Laravel";
  $this->postJson('/api/resume/check',['resume_text'=>$text])->assertOk()->assertJsonPath('extracted_text',$text);
  $this->get('/ats-resume-checker')->assertOk()->assertSee('Preview the text Formnexa extracted');
 }
}
