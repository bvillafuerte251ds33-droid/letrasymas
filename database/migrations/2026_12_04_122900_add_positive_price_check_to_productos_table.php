
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE productos
            ADD CONSTRAINT chk_productos_precio_positivo
            CHECK (precio > 0)
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE productos
            DROP CHECK chk_productos_precio_positivo
        ");
    }
};
