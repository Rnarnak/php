<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс пользователя системы.
 */
class User
{
	/**
	 * Конструктор пользователя с продвижением свойств.
	 *
	 * @param string $name Имя пользователя.
	 * @param string $login Логин пользователя.
	 * @param string $password Пароль пользователя.
	 */
	public function __construct(
		public string $name,
		public string $login,
		private string $password
	) {
	}

	/**
	 * Деструктор пользователя.
	 */
	public function __destruct()
	{
		echo "<p>Пользователь {$this->login} удален.</p>\n";
	}

	/**
	 * Выводит информацию о пользователе.
	 *
	 * @return void
	 */
	public function showInfo(): void
	{
		echo "<p>Имя: {$this->name}, логин: {$this->login}</p>\n";
	}
}