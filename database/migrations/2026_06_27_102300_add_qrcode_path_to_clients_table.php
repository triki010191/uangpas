<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQrcodePathToClientsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('clients', 'qrcode_path')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('qrcode_path')->nullable()->after('address');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('clients', 'qrcode_path')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->dropColumn('qrcode_path');
            });
        }
    }
}
