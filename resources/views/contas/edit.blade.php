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
                <span>Editar cadastro</span>
                </div>
                
                <span>
                    <a href="{{ route( 'conta.edit', ['contaSelecionadaId' => $conta->id] ) }}">
                        <button class="btn btn-outline-primary btn-sm">Editar</button>
                    </a>    
                </span>
            </div>
           
            <!-- Feedback de sucesso/erro para o usúario -->
            <x-alert />
            
            <div class="card-body">
                <form class="row g-3" action="{{ route('conta.update', ['contaSelecionadaId' => $conta->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="col-md-12 col-sm-12">
                        <label for="nome" class="form-label">Nome</label>
                        <input 
                            type="text" 
                            name="nome" 
                            class="form-control" 
                            id="nome" 
                            placeholder="Digite como escrito no RG"
                            value="{{ old('nome', $conta->nome) }}">
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label for="valor" class="form-label">Valor</label>
                        <input 
                            type="text" 
                            name="valor" 
                            class="form-control" 
                            id="valor" 
                            placeholder="Digite o valor"
                            value="{{ old('valor', isset($conta->valor) ? number_format($conta->valor, 2, ',', '.') : '' ) }}">
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label for="vencimento" class="form-label">Data de vencimento</label>
                        <input 
                            type="date" 
                            name="vencimento" 
                            class="form-control" 
                            id="vencimento" 
                            placeholder="Digite o vencimento"
                            value="{{ old('vencimento', $conta->vencimento ? \Carbon\Carbon::parse($conta->vencimento)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label for="situacao_conta_id" class="form-label">Situação da Conta</label>
                        <select name="situacao_conta_id" class="form-control select2" id="situacao_conta_id">
                            <option value="">Selecione</option>
                            @foreach($situacoes as $situacao)
                                <option value="{{ $situacao->id }}" {{ old('situacao_conta_id', $conta->situacao_conta_id) == $situacao->id ? 'selected' : '' }}>
                                    {{ $situacao->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                        <a class="btn btn-secondary btn-sm" href="{{ route( 'conta.show', ['contaSelecionadaId' => $conta->id]) }}">
                             Cancelar
                        </a>
                        <button class="btn btn-success btn-sm" type="submit">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
@endsection
