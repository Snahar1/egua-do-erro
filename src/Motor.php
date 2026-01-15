<?php

namespace EguaDoErro;

use CurupiraDoc\Escritor;
use BanzeiroLogs\Registrador;

/**
 * 🐎 SCORPION: EguaDoErro - O Depurador do Norte
 * --------------------------------------------------------------------------
 * @author Sérgio Nahar <sergio.ac.nahar@gmail.com>
 * @package EguaDoErro
 * 📜 @description Tratamento de exceções com parser de tags Better Comments.
 * --------------------------------------------------------------------------
 */
class Motor
{
    public static function ativar()
    {
        set_error_handler([__CLASS__, 'manejarErro']);
        set_exception_handler([__CLASS__, 'manejarExcecao']);
    }

    public static function gritar(int $codigo, string $mensagem = "")
    {
        if (!headers_sent()) { http_response_code($codigo); }
        
        if (class_exists('\\BanzeiroLogs\\Registrador')) {
            Registrador::gravar("ERR_" . $codigo, $mensagem);
        }

        $tipo = ($codigo >= 500) ? 'erro' : 'aviso';
        die(Escritor::flashCard($tipo, "<h2>Erro $codigo</h2><p>$mensagem</p>"));
    }

    public static function manejarExcecao($e)
    {
        self::renderizarTela($e->getMessage(), $e->getFile(), $e->getLine());
    }

    public static function manejarErro($nv, $msg, $arq, $lin)
    {
        self::renderizarTela($msg, $arq, $lin);
    }

    public static function parsearComentarios($codigo)
    {
        $html = "";
        $tags = ['SCORPION', 'JAPURA', 'ICOARACI', 'ALERTA', 'AVISO', 'NOTA', 'TODO'];
        
        foreach ($tags as $t) {
            if (preg_match("/$t: (.*)/", $codigo, $m)) {
                $c = self::obterCorTag($t);
                $html .= "<div><b style='color:$c'>$t</b>: " . htmlspecialchars($m[1]) . "</div>";
            }
        }
        return $html ?: "Sem documentação.";
    }

    private static function obterCorTag($t)
    {
        if ($t == 'SCORPION') return '#18bc9c';
        if ($t == 'JAPURA')   return '#3498db';
        if ($t == 'ICOARACI') return '#f39c12';
        if ($t == 'ALERTA')   return '#e74c3c';
        return '#ffffff';
    }

    private static function renderizarTela($m, $a, $l)
    {
        $src = file_exists($a) ? file_get_contents($a) : "";
        $doc = self::parsearComentarios($src);

        echo "<div style='background:#1e1e1e;color:#fff;padding:20px;font-family:sans-serif;'>";
        echo "<h3>Égua do Erro!</h3><p>$m</p><p>$a:$l</p>";
        echo "<div style='border-top:1px solid #444;margin-top:10px;'>$doc</div></div>";
        die();
    }
}
