<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pop; // Importa o Model Pop para acessar o banco
use App\Mail\RevisionAlertMail; // Importa a classe de e-mail que você criou
use Illuminate\Support\Facades\Mail; // Importa a ferramenta de envio de e-mail
class SendRevisionAlerts extends Command
{
    /**
     * O nome e a assinatura do comando que você usará no terminal.
     * Uso: php artisan app:send-revision-alerts
     */
    protected $signature = 'app:send-revision-alerts';

    /**
     * A descrição do comando para o menu do artisan.
     */
    protected $description = 'Verifica POPs que vencem em 3 meses e envia um alerta por e-mail';

    /**
     * Executa o comando do console.
     */
    public function handle()
    {
        // 1. Define a data alvo: Hoje + 3 meses (90 dias)
        $dataAlvo = now()->addMonths(3)->format('Y-m-d');

        // 2. Busca no banco os POPs cuja 'Proxima_Revisao' seja igual a essa data
        // Usamos o with('sector') para carregar o nome do setor também
        $popsParaRevisar = Pop::with('sector')
            ->whereDate('Proxima_Revisao', $dataAlvo)
            ->get();

        // 3. Verifica se encontrou algum registro
        if ($popsParaRevisar->isEmpty()) {
            $this->info("Nenhum procedimento vence em: " . date('d/m/Y', strtotime($dataAlvo)));
            return 0;
        }

        $this->info("Encontrado(s) " . $popsParaRevisar->count() . " procedimento(s) para alertar.");

        // 4. Loop para enviar o e-mail para cada POP encontrado
        foreach ($popsParaRevisar as $pop) {
            try {
                // Aqui você define para quem o e-mail será enviado. 
                // Pode ser um e-mail fixo da Qualidade ou o e-mail do setor.
                $destinatario = 'qualidade@nazca.com.br'; 

                Mail::to($destinatario)->send(new RevisionAlertMail($pop));

                $this->info("E-mail enviado com sucesso para o POP: {$pop->codigo}");
            } catch (\Exception $e) {
                $this->error("Falha ao enviar e-mail para o POP {$pop->codigo}: " . $e->getMessage());
            }
        }

        $this->info("Processo de verificação concluído!");
        return 0;
    }
}