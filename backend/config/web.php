<?php
return [
	'id' => 'notes-api',
	'basePath' => dirname(__DIR__),
	'bootstrap' => ['log'],
	'components' => [
		'user' => [
			'identityClass' => 'yii\web\IdentityInterface',
			'enableAutoLogin' => false,
			'enableSession' => false,
		],
		'request' => [
			'cookieValidationKey' => 'secret',
			'parsers' => [
				'application/json' => 'yii\web\JsonParser',
			],
		],
		'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'rules' => [
				['class' => 'yii\rest\UrlRule', 'controller' => ['note']],
			],
		],
		'db' => [
			'class' => 'yii\db\Connection',
			'dsn' => 'mysql:host=db;dbname=notes',
			'username' => 'root',
			'password' => 'root',
			'charset' => 'utf8',
		],
	],
];
