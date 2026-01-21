<?php

use yii\db\Migration;

class m260120_091621_create_vacancy_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        if (!in_array('vacancy', $this->db->schema->getTableNames())) {
            $this->createTable('vacancy', [
                'id' => $this->primaryKey(),
                'title' => $this->string()->notNull(),
                'description' => $this->text()->notNull(),
                'salary' => $this->decimal(10, 2)->notNull(),
            ]);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('vacancy');
    }
}
