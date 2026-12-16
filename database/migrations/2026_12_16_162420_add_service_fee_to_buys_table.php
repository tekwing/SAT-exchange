
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceFeeToBuysTable extends Migration
{
    public function up()
    {
        Schema::table('buys', function (Blueprint $table) {
            $table->decimal('service_fee', 29, 18)->default(0);
        });
    }

    public function down()
    {
        Schema::table('buys', function (Blueprint $table) {
            $table->dropColumn('service_fee');
        });
    }
}
