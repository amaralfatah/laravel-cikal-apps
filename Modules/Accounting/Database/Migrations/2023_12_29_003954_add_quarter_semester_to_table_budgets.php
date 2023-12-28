<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        $addColoumns = ['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4', 'semester_1', 'semester_2', 'yearly'];
        foreach ($addColoumns as $key => $coloumn) {
            if (!Schema::hasColumn('budgets', $coloumn)) {
                Schema::table('budgets', function (Blueprint $table) use ($addColoumns, $coloumn, $key) {
                    $table->float($coloumn)->after(($key == 0) ? 'month_12' : $addColoumns[$key-1]);
                });
            };
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('', function (Blueprint $table) {
            $addColoumns = ['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4', 'semester_1', 'semester_2', 'yearly'];
            foreach ($addColoumns as $key => $coloumn) {
                if (Schema::hasColumn('budgets', $coloumn)) {
                    Schema::table('budgets', function (Blueprint $table) use ($coloumn) {
                        $table->dropColumn($coloumn);
                    });
                };
            }
        });
    }
};
