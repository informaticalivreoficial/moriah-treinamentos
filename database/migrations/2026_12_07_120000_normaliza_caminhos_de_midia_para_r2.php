<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Os arquivos de mídia do site ficam no bucket R2 dentro de
     * "moriahtreinamento/". Os registros antigos guardavam o prefixo legado
     * "moriah-treinamentos/", o que duplicava a pasta (R2_ROOT + prefixo) e
     * quebrava a exibição das imagens. Aqui o prefixo é removido para que os
     * caminhos passem a ser relativos à raiz configurada em R2_ROOT.
     */
    public function up(): void
    {
        $columns = [
            'slides' => ['imagem'],
            'configuracoes' => [
                'logomarca',
                'logomarca_admin',
                'favicon',
                'metaimg',
                'imgheader',
                'marcadagua',
            ],
            'users' => ['avatar'],
            'post_gb' => ['path'],
        ];

        foreach ($columns as $table => $tableColumns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($tableColumns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                DB::table($table)
                    ->where($column, 'like', 'moriah-treinamentos/%')
                    ->update([
                        $column => DB::raw("REPLACE($column, 'moriah-treinamentos/', '')"),
                    ]);
            }
        }
    }

    /**
     * Ajuste de dados legados: não há como saber com segurança quais registros
     * já existiam antes desta migração, então o rollback é intencionalmente
     * vazio para não corromper caminhos novos.
     */
    public function down(): void
    {
        //
    }
};
