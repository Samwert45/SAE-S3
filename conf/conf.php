<?php
class conf{
    static private array $databases = array(
        'hostname' => 'localhost',
        'database' => 'synop',
        'login '   => 'root',
        'password' => '');
cxxcx
    static public function getLogin(): string{
        return statuc::$databases['login']; }

    static public function getHostname(): string{
        return static::$database['hostname'];
    }
    
    public static function getPassword(): string{
        return static::$databases['password'];
    }

    static public function getDatabase(): string{
        return static::$databases['database'];
    }  
}
?>