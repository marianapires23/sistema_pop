<h2>Atenção: Alerta de Revisão de Procedimento</h2>
<p>O POP abaixo está a 3 meses da data de revisão programada:</p>

<ul>
    <li><strong>Código:</strong> {{ $pop->codigo }}</li>
    <li><strong>Descrição:</strong> {{ $pop->descricao }}</li>
    <li><strong>Data da Próxima Revisão:</strong> {{ date('d/m/Y', strtotime($pop->Proxima_Revisao)) }}</li>
</ul>

<p>Por favor, acesse o sistema para iniciar o processo de atualização.</p>