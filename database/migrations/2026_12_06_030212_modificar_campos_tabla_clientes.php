
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('cli_contrasena', 255)->change();
            $table->string('cli_tipo_cliente', 20)->change();
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('cli_contrasena', 20)->change();
            $table->char('cli_tipo_cliente', 1)->change();
        });
    }
};
