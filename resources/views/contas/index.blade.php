@extends('layout.admin')

@section('content')
    <div class="card mt-3 mb-4 border-ligth shadow">
        <div class="card-header d-flex justify-content-between">
            <span>Pesquisar pelo(a):</span>
        </div>

        <div class="card-body">
            <form action="{{ route('conta.index') }}">
                <div class="row">

                    <div class="col-md-3 col-sm-12">
                        <label class="form-label" for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" class="form-control" value="{{ $nome }}" 
                        placeholder="Nome da conta">
                    </div>

                    <div class="col-md-3 col-sm-12">
                        <label class="form-label" for="nome">Data início</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="{{ $data_inicio }}">
                    </div>
                    
                    <div class="col-md-3 col-sm-12">
                        <label class="form-label" for="nome">Data fim</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" value="{{ $data_fim }}">
                    </div>

                    <div class="col-md-3 col-sm-12 mt-3 pt-3">
                        <button type="submit" class="btn btn-info bt-sm">Pesquisar</button>
                        <a href="{{ route('conta.index') }}" class="btn btn-secondary bt-sm">Limpar</a>
                    </div>

                </div>
            </form>
        </div>


    </div>
        <div class="card mt-4 mb-4 border-light shadow">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Registro de clientes</span>

                <div class="actions d-flex gap-2 align-items-center">
                    <span>
                        <a 
                            class="btn btn-primary btn-sm" 
                            href="{{ route('conta.create') }}">
                            Cadastrar nova conta
                        </a> 
                    </span>    
                    <div class="dropdown">
                        <button class="btn btn-warning btn-sm btnBaixar dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 -960 960 960">
                                <path d="M480-320 280-520l56-58 104 104v-326h80v326l104-104 56 58-200 200ZM240-160q-33 0-56.5-23.5T160-240v-120h80v120h480v-120h80v120q0 33-23.5 56.5T720-160H240Z"/>
                            </svg>
                            Baixar
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ url('gerar-pdf-conta?' . request()->getQueryString()) }}">
                                    PDF
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('gerar-csv-conta?' . request()->getQueryString()) }}">
                                    Excel
                                </a>
                            </li>
                            <li><a class="dropdown-item" href="{{ url('gerar-word-conta?' . request()->getQueryString()) }}">
                                    Word
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-success btn-sm btnSendEmail dropdown-toggle d-flex align-items-center gap-1" 
                                type="button" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 -960 960 960">
                                <path d="M720-80q-50 0-85-35t-35-85q0-7 1-14.5t3-13.5L322-392q-17 15-38 23.5t-44 8.5q-50 0-85-35t-35-85q0-50 35-85t85-35q23 0 44 8.5t38 23.5l282-164q-2-6-3-13.5t-1-14.5q0-50 35-85t85-35q50 0 85 35t35 85q0 50-35 85t-85 35q-23 0-44-8.5T638-672L356-508q2 6 3 13.5t1 14.5q0 7-1 14.5t-3 13.5l282 164q17-15 38-23.5t44-8.5q50 0 85 35t35 85q0 50-35 85t-85 35Z"/>
                            </svg>
                            Compartilhar
                        </button>
                        <ul class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('conta.send-email-pendente') }}">
                                E-mail
                            </a>
                            <a class="dropdown-item" href="#">
                                WhatsApp
                            </a>
                        </ul>
                    </div>
                </div>
            </div>
           
            <!-- Feedback de sucesso para o usúario -->
            <x-alert />

            <div class="card-body">
                <table class="table">
                    @if($contas->count() > 0)
                    <thead>
                        <tr>
                            <th ecope="col">Nome</th>
                            <th ecope="col">Plano</th>
                            <th ecope="col">Vencimento</th>
                            <th ecope="col">Situação</th>
                        </tr>
                    </thead>
                    @endif
                    <tbody>
                        @forelse ($contas as $conta)
                            <tr>
                                <td>{{$conta->nome}}</td>
                                <td>{{ number_format($conta->valor, 2, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($conta->vencimento)->tz('America/Sao_Paulo')->format('d/m/Y') }}</td>
                                <td>
                                    <a id="situation"href="{{ route('conta.change-situation', ['contaSelecionadaId' => $conta->id]) }}"
                                    tabindex="0"
                                    role="button"
                                    data-bs-toggle="popover" 
                                    data-bs-trigger="hover" 
                                    title="Clique para alterar a situação" 
                                    data-bs-content="Opções: Paga, pendente e cancelada">
                                        {!! '<span class="badge text-bg-' . $conta->situacaoConta->cor . ' ">' . $conta->situacaoConta->nome . '</span>' !!}
                                    </a>
                                </td>
                                <td class="d-md-flex justify-content-center">
                                    <a href="{{ route('conta.show', ['contaSelecionadaId' => $conta->id] ) }}">
                                        <button class="btn btn-outline-primary btn-sm me-2">Ver detalhes</button>
                                    </a>
                                    <a href="{{ route('conta.edit', ['contaSelecionadaId' => $conta->id] ) }}">
                                        <button class="btn btn-outline-primary btn-sm me-2">Editar</button>
                                    </a>
                                    <form id="formExcluir{{$conta->id}}" action="{{ route('conta.destroy', ['contaSelecionadaId' => $conta->id] ) }}" method="POST">
                                        @csrf
                                        @method('delete')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm me-2 btnDelete"
                                            data-delete-id="{{ $conta->id }}">
                                            
                                            Apagar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <span class=" col-12 btn btn-primary btn mt-3 mb-3" style="color: white;">
                                Nenhum registro encontrado
                            </span>
                        @endforelse
                    </tbody>
                </table>
                {{ $contas->onEachSide(0)->links() }}
            </div>
        
            <div class="container_buttons"></div>
        </div>
@endsection
