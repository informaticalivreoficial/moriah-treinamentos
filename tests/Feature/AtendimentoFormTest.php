<?php

namespace Tests\Feature;

use App\Mail\Web\Atendimento;
use App\Mail\Web\AtendimentoRetorno;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AtendimentoFormTest extends TestCase
{
    public function test_atendimento_form_sends_emails_and_returns_success(): void
    {
        Mail::fake();

        $response = $this->get('/sendEmail?'.http_build_query([
            'nome' => 'Visitante Teste',
            'email' => 'visitante@example.com',
            'mensagem' => 'Mensagem de teste',
        ]));

        $response->assertOk();
        $response->assertJsonStructure(['sucess']);
        Mail::assertSent(Atendimento::class);
        Mail::assertSent(AtendimentoRetorno::class);
    }

    public function test_atendimento_form_returns_json_error_when_mail_fails(): void
    {
        config(['mail.default' => 'mailer-inexistente']);

        $response = $this->get('/sendEmail?'.http_build_query([
            'nome' => 'Visitante Teste',
            'email' => 'visitante@example.com',
            'mensagem' => 'Mensagem de teste',
        ]));

        $response->assertOk();
        $response->assertJsonStructure(['error']);
    }
}
