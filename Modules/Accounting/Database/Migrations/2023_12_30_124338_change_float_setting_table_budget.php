<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('', function (Blueprint $table) {
            $addColoumns = ['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4', 'semester_1', 'semester_2', 'yearly'];
            foreach ($addColoumns as $key => $coloumn) {
                if (Schema::hasColumn('budgets', $coloumn)) {
                    Schema::table('budgets', function (Blueprint $table) use ($coloumn) {
                        $table->float($coloumn,32,2)->change();
                    });
                };
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
