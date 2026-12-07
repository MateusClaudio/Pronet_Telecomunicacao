
Olá,
Contas a pagar: 

@if(count($contas) > 0)
@foreach($contas as $conta)
{{ $conta->nome }}: R$ {{number_format($conta->valor, 2, ',', '.')}} 
- {{ $conta->situacaoConta->nome }}
- {{\Carbon\Carbon::parse($conta->vencimento)->format('d/m/Y')}}
@endforeach
@else
Não há contas a pagar.
@endif
    
Atenciosamente,
Pronet | Subúrbio Telecomunicações
