<?php

use yii\db\Migration;

class m251218_104200_create_note_table extends Migration
{
	public function safeUp()
	{
		$this->createTable('note', [
			'id' => $this->primaryKey(),
			'title' => $this->string()->notNull(),
			'content' => $this->text()->notNull(),
			'created_at' => $this->integer(),
			'updated_at' => $this->integer(),
		]);
	}
}