<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Exception;
use App\Http\Requests\ContaRequest;
use App\Mail\SendMailContaPagar;
use App\Models\Conta;
use App\Models\SituacaoConta;
use Illuminate\Support\Facades\Log;


class SendEmailContaController extends Controller
{
    // Envia e-mail para contas pendentes
    public function sendEmailPendenteConta()
    {
        try {
            // Obter a data atual
            $dataAtual = Carbon::now()->toDateString();

            // Recuperar as contas do Banco de Dados com a data atual (vencidas)
            $contas = Conta::where('vencimento', $dataAtual)
            ->with('situacaoConta')
            ->get();

            // Enviar os dados para enviar e-mail
            Mail::to(env('MAIL_TO'))->send(new SendMailContaPagar($contas));


            Log::info('E-mail enviado para contas pendentes');
            return back()->with('success', 'E-mail enviado com sucesso!');

            
        } catch (Exception $error) {
            Log::error('Erro ao enviar e-mail para contas pendentes: ', ['mensagem' => $error->getMessage() ] );
            return back()->with('error', 'E-mail não enviado!');
        }
    }

}