@extends('layout.email')
@section('content')
    <p>Olá,</p>
    <p>Contas a pagar: </p>
    @if(count($contas) > 0)
        @foreach($contas as $conta)
            - <strong>
                <a style="text-decoration: none;" href="{{ route('conta.show', $conta->id) }}">{{ $conta->nome }}</a>
            </strong>: R$ {{number_format($conta->valor, 2, ',', '.')}} 
            - {{ $conta->situacaoConta->nome }}
            - {{\Carbon\Carbon::parse($conta->vencimento)->format('d/m/Y')}}<br>
        @endforeach
    @else
        <p>Não há contas a pagar.</p>
    @endif
    <br><br>
    <p>Atenciosamente,</p>
    <p>Pronet | Subúrbio Telecomunicações</p>
@endsection