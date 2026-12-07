<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use App\Http\Requests\ContaRequest;
use App\Models\Conta;
use App\Models\SituacaoConta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ContaController extends Controller
{
    // Recupera os registro do BD
    public function index(Request $request) 
    {
        // Filtra os dados pelo campo de pessquisa
        $contas = Conta::when($request->has('nome'), function($whenQuery) use($request) {
            $whenQuery->where('nome', 'like', '%' . $request->nome . '%');
        })
        // Filtra os dados pela data de início
        ->when($request->filled('data-inicio'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '>=', \Carbon\Carbon::parse($request->data_inicio)->format
            ('Y-m-d'));
        })
        // Filtra os dados pela data fim
        ->when($request->filled('data_fim'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '<=', \Carbon\Carbon::parse($request->data_fim)->format
            ('Y-m-d'));
        })
        ->with('situacaoConta')
        ->orderByDesc('created_at')
        ->paginate(10)
        ->withQueryString();

        
        
        // Carrega a view
        return view('contas.index', [
            'contas' => $contas,
            'nome' => $request->nome,
            'data_inicio' => $request->data_inicio,
            'data_fim' => $request->data_fim,
        ]);
    }

    // Criar formulário
    public function create()
    {
        $situacoesContas = SituacaoConta::orderBy('nome', 'asc')->get();
        return view('contas.create', ['situacoes' => $situacoesContas]);
        
    }

    // Cadastrar no BD nova conta 
    public function store(ContaRequest $request)
    {
        // Validar formulário
        $request->validated();

        try {
            // Cadastrar no BD na tabela 'contas' os valores de todos os campos
            $conta = Conta::create([
                'nome' => $request->nome,
                'valor' => str_replace(',', '.', str_replace('.', '', $request->valor)),
                'vencimento' => $request->vencimento,
                'situacao_conta_id' => $request->situacao_conta_id
            ]);
            
            // Salvar log
            Log::info('Conta cadastrada', ['id' => $conta->id, 'conta' => $conta]);

            // Redirecionar para tela de vizualização + mensagem de sucesso.
            return redirect()->route('conta.show', ['contaSelecionadaId' => $conta->id])->with('success', 'Cliente cadastrada com sucesso');
            
        } catch (Exception $error) {
            // Salvar Log
            Log::warning('Erro ao tentar salvar registro', ['erro' => $error->getMessage()]);

            // Retorna mensagem de erro personalizada.
            return back()->withInput()->with('error', 'Não foi possível cadastrar. Tente novamente mais tarde');
        }

    }

    // Mostar contas salvas no BD
    public function show(Conta $contaSelecionadaId)
    {
        // Exibi detalhes da conta apontada pela URL por meio do ID
        return view ('contas.show', ['conta' => $contaSelecionadaId]);
    }

    // Carregar formulário editar conta
    public function edit(Conta $contaSelecionadaId)
    {
        $situacoesContas = SituacaoConta::orderBy('nome', 'asc')->get();
        return view('contas.edit', [
            'conta' => $contaSelecionadaId, 
            'situacoes' => $situacoesContas]);
    }

    // Editar no BD a conta
    public function update(ContaRequest $request, Conta $contaSelecionadaId)
    {   
        $request->validated();

        try {
           $contaEditada = $contaSelecionadaId->update([
            'nome' => $request->nome,
            'valor' => str_replace( ',', '.', str_replace( '.', '', $request->valor) ),
            'vencimento' => $request->vencimento
        ]);

        // Salvar log
        Log::info('Conta editada', ['conta' => $contaSelecionadaId]);
        
        // Redirecionar para tela de vizualização + mensagem de sucesso.
        return redirect()->route('conta.show', ['contaSelecionadaId' => $contaSelecionadaId->id])->with('success', 'Registro editado com sucesso');

        } catch (Exception $error) {

            // Salvar Log
            Log::warning('Erro ao tentar editar registro', ['erro' => $error->getMessage()]);

            // Retorna mensagem de erro personalizada.
            return back()->withInput()->with('error', 'Não foi possível editar no momento. Tente novamente mais tarde');
        }
    }

    // Excluir a conta do BD
    public function destroy(Conta $contaSelecionadaId)
    {
        $contaSelecionadaId->delete();

        return redirect()->route('conta.index')->with('success', 'Conta apagada');
    }

    // Alterar a situação da conta ao clicar em cima do ícone de situação
    public function changeSituation(Conta $contaSelecionadaId)
    {
        try {
            $contaSelecionadaId->update([
                'situacao_conta_id' => $contaSelecionadaId->situacao_conta_id == 1 ? 2 : ($contaSelecionadaId->situacao_conta_id == 2 ? 3 : 1)
            ]);

            Log::info('Situação da conta editada', ['conta' => $contaSelecionadaId]);
            return back()->with('success', 'Situação editada com sucesso');

        } catch (Exception $error) {
            Log::warning('Erro ao tentar alterar situação da conta', ['erro' => $error->getMessage()]);
            return back()->withInput()->with('error', 'Não foi possível alterar situação da conta');
        }
    }

    public function gerarPdf(Request $request) 
    {
        // Filtra os dados pelo campo de pessquisa
        $contas = Conta::when($request->has('nome'), function($whenQuery) use($request) {
            $whenQuery->where('nome', 'like', '%' . $request->nome . '%');
        })
        // Filtra os dados pela data de início
        ->when($request->filled('data_inicio'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '>=', \Carbon\Carbon::parse($request->data_inicio)->format
            ('Y-m-d'));
        })
        // Filtra os dados pela data fim
        ->when($request->filled('data_fim'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '<=', \Carbon\Carbon::parse($request->data_fim)->format
            ('Y-m-d'));
        })
        ->orderByDesc('created_at')
        ->get();

        $totalValor = $contas->sum('valor');

        $pdf = PDF::loadView('contas.gerar-pdf', [
            'contas' => $contas,
            'totalValor' => $totalValor
        ])->setPaper('a4','portrait');

        return $pdf->download('listar_contas.pdf');
    }

    public function gerarCsv(Request $request)
    {
        // Filtra os dados pelo campo de pessquisa
        $contas = Conta::when($request->has('nome'), function($whenQuery) use($request) {
            $whenQuery->where('nome', 'like', '%' . $request->nome . '%');
        })
        // Filtra os dados pela data de início
        ->when($request->filled('data_inicio'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '>=', \Carbon\Carbon::parse($request->data_inicio)->format
            ('Y-m-d'));
        })
        // Filtra os dados pela data fim
        ->when($request->filled('data_fim'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '<=', \Carbon\Carbon::parse($request->data_fim)->format
            ('Y-m-d'));
        })
        ->with('situacaoConta')
        ->orderBy('vencimento')
        ->get();

        $totalValor = $contas->sum('valor');    

        // Criar o arquivo temporário
        $csvNomeDoArquivo = tempnam(sys_get_temp_dir(), 'scv_' . Str::ulid());
        // Abrir o arquivo na forma de escrita
        $arquivoAberto = fopen($csvNomeDoArquivo, 'w');
        // Criar o cabeçalho do excel
        $cabecalho = [
            'id', 'Nome', 
            'Vencimento', 
            mb_convert_encoding('Situação', 'ISO-8859-1', 'UTF-8'), 
            'Valor'
        ];
        // Escrever o cabeçalho no arquivo
        fputcsv($arquivoAberto, $cabecalho, ';');
        // Ler os registros recuperados do banco de dados
        foreach($contas as $conta) {
            $contaArray = [
                'id' => $conta->id,
                'nome' => mb_convert_encoding($conta->nome, 'ISO-8859-1', 'UTF-8') ,
                'vencimento' => $conta->vencimento,
                'situacao' => mb_convert_encoding($conta->situacaoConta->nome, 'ISO-8859-1', 'UTF-8') ,
                'valor' => number_format($conta->valor, 2, ',', '.'),
            ];
            // Escrever os registros no arquivo
            fputcsv($arquivoAberto, $contaArray, ';');
        }
        // Criar rodapé do excel
        $rodape = ['', '', '', '', number_format($totalValor, 2, ',', '.')];
        // Escrever o rodapé no arquivo
        fputcsv($arquivoAberto, $rodape, ';');
        // Fechar o arquivo
        fclose($arquivoAberto);
        // Retornar o arquivo
        return response()->download($csvNomeDoArquivo, 'relatorio_contas.csv' . Str::ulid() . '.');

    }
}