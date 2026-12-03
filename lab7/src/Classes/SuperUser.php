<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс привилегированного пользователя (суперпользователя).
 */
class SuperUser extends User
{
	/**
	 * Конструктор суперпользователя.
	 *
	 * @param string $name Имя пользователя.
	 * @param string $login Логин пользователя.
	 * @param string $password Пароль пользователя.
	 * @param string $role Роль пользователя.
	 */
	public function __construct(
		string $name,
		string $login,
		string $password,
		public string $role
	) {
		parent::__construct($name, $login, $password);
	}

	/**
	 * Выводит информацию о суперпользователе, включая роль.
	 *
	 * @return void
	 */
	public function showInfo(): void
	{
		echo "<p>Имя: {$this->name}, логин: {$this->login}, роль: {$this->role}</p>\n";
	}
}