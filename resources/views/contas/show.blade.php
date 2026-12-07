@extends('layout.admin')
@section('content')
        <div class="card mt-4 mb-4 border-light shadow">
            <div class="card-header d-flex justify-content-between">
                <div class="left_header d-flex">
                    <a href="{{ route( 'conta.index' ) }}">
                        <button class="btn btn-primary btn-sm me-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                            </svg>
                        </button>
                    </a>   
                <span>Detalhes do cliente</span>
                </div>
                
                <span>
                    <a href="{{ route( 'conta.edit', ['contaSelecionadaId' => $conta->id] ) }}">
                        <button class="btn btn-outline-primary btn-sm">Editar</button>
                    </a>    
                </span>
            </div>
           
            <!-- Feedback de sucesso para o usúario -->
            <x-alert />

            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Nome</dt>
                    <dd class="col-sm-9">{{$conta->nome}}

                    <dt class="col-sm-3">Plano</dt>
                    <dd class="col-sm-9">{{ number_format($conta->valor, 2, ',', '.') }}

                    <dt class="col-sm-3">Data de pagamento</dt>
                    <dd class="col-sm-9">1º dia útil

                    <dt class="col-sm-3">Data de vencimento</dt>
                    <dd class="col-sm-9">{{ \Carbon\Carbon:: parse($conta->vencimento)->tz('America/Sao_Paulo')->format('d/m/y')}}

                    <dt class="col-sm-3">Situação</dt>
                    <dd class="col-sm-9">
                        <a id="situation"href="{{ route('conta.change-situation', ['contaSelecionadaId' => $conta->id]) }}"
                            tabindex="0"
                            role="button"
                            data-bs-toggle="popover" 
                            data-bs-trigger="hover" 
                            title="Clique para alterar a situação" 
                            data-bs-content="Opções: Paga, pendente e cancelada">
                            {!! '<span class="badge text-bg-' . $conta->situacaoConta->cor . ' ">' . $conta->situacaoConta->nome . '</span>' !!}
                        </a>
                    <dt class="col-sm-3">Cliente desde</dt>
                    <dd class="col-sm-9">{{ \Carbon\Carbon::parse($conta->created_at)->format('d/m/Y H:i:s') }}

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">Inativo
                </dl>
            </div>
        
            <div class="container_buttons"></div>
                
            
        
        </div>
@endsection
