<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TabIps extends Model
{
    protected $table = 'tab_ips';
    protected $primaryKey = 'ipid';

    protected $fillable = ['ip', 'bloqueada'];

    /**
     * Verificar si una IP está bloqueada
     */
    public static function isBlocked($ip)
    {
        return self::where('ip', $ip)
            ->where('bloqueada', 1)
            ->exists();
    }

    /**
     * Bloquear una IP permanentemente
     */
    public static function blockIp($ip, $reason = null)
    {
        return self::updateOrCreate(
            ['ip' => $ip],
            ['bloqueada' => 1]
        );
    }

    /**
     * Desbloquear una IP
     */
    public static function unblockIp($ip)
    {
        return self::where('ip', $ip)->update(['bloqueada' => 0]);
    }

    /**
     * Obtener todas las IPs bloqueadas
     */
    public static function getBlockedIps()
    {
        return self::where('bloqueada', 1)->get();
    }
}
