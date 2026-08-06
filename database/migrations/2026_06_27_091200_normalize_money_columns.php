<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class NormalizeMoneyColumns extends Migration
{
    public function up()
    {
        DB::statement('UPDATE clients SET amount = ROUND(COALESCE(amount, 0), 2), before_amount = ROUND(COALESCE(before_amount, 0), 2)');
        DB::statement('UPDATE sales SET total = ROUND(total, 2)');
        DB::statement('UPDATE topup_applications SET topup_amount = ROUND(COALESCE(topup_amount, 0), 2)');

        DB::statement('ALTER TABLE clients MODIFY amount DECIMAL(15,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE clients MODIFY before_amount DECIMAL(15,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE sales MODIFY total DECIMAL(15,2) UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE topup_applications MODIFY topup_amount DECIMAL(15,2) NOT NULL DEFAULT 0');
    }

    public function down()
    {
        DB::statement('ALTER TABLE clients MODIFY amount DOUBLE(22,0) NULL DEFAULT 0');
        DB::statement('ALTER TABLE clients MODIFY before_amount DOUBLE(22,0) NULL DEFAULT 0');
        DB::statement('ALTER TABLE sales MODIFY total DOUBLE(22,2) UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE topup_applications MODIFY topup_amount DECIMAL(15,2) NULL');
    }
}
