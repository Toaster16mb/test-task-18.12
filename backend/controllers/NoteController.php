<?php
namespace app\controllers;

use yii\filters\Cors;
use yii\rest\ActiveController;

class NoteController extends ActiveController
{
	public $modelClass = 'app\models\Note';

	public function behaviors()
	{
		$behaviors = parent::behaviors();

		$behaviors['corsFilter'] = [
			'class' => Cors::class,
			'cors' => [
				'Origin' => ['http://localhost:5173'], // или ['*'] для всех
				'Access-Control-Request-Method' => ['GET','POST','PUT','DELETE','OPTIONS'],
				'Access-Control-Allow-Credentials' => true,
				'Access-Control-Allow-Headers' => ['*'],
			],
		];

		return $behaviors;
	}
}