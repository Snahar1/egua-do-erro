<?php

namespace EguaDoErro;

use CurupiraDoc\Escritor;
use BanzeiroLogs\Registrador;

/**
 * 🐎 SCORPION: EguaDoErro - O Depurador do Norte
 * --------------------------------------------------------------------------
 * @author Sérgio Nahar <sergio.ac.nahar@gmail.com>
 * @package EguaDoErro
 * 📜 @description Responsável por interceptar falhas e renderizar a documentação das tags,
 * tratamento de exceções com parser de tags Better Comments.
 * 📅 @created 2026-01-15
 * --------------------------------------------------------------------------
 */
class Motor
{
    /**
     * 🦂 SCORPION: Ativa os manipuladores de erro e exceção do PHP.
     */
    public static function ativar()
    {
        set_error_handler([__CLASS__, 'manejarErro']);
        set_exception_handler([__CLASS__, 'manejarExcecao']);
    }

    /**
     * 📢 JAPURA: gritar()
     * 📝 @description Exibe páginas de erro estilizadas (404, 403, 500).
     */
    public static function gritar(int $codigo, string $mensagem = "")
    {
        http_response_code($codigo);
        
        // Registra a falha no BanzeiroLogs antes de parar tudo
        if (class_exists('\\BanzeiroLogs\\Registrador')) {
            Registrador::gravar("HTTP_ERROR_{$codigo}", $mensagem);
        }

        $titulos = [
            404 => "Página não encontrada no mapa!",
            403 => "Acesso Proibido!",
            500 => "Égua do Erro Interno!"
        ];

        $titulo = $titulos[$codigo] ?? "Erro Desconhecido";
        $tipo = ($codigo >= 500) ? 'erro' : 'aviso';

        die(Escritor::flashCard($tipo, "<h2>$codigo - $titulo</h2><p>$mensagem</p>"));
    }

    /**
     * JAPURA: Captura uma exceção e prepara a exibição visual.
     */
    public static function manejarExcecao($excecao)
    {
        self::renderizarTela(
            $excecao->getMessage(),
            $excecao->getFile(),
            $excecao->getLine(),
            $excecao->getTrace()
        );
    }
  
  /**
     * ALERTA: Converte erros nativos do PHP em exceções para padronizar o fluxo.
     */
    public static function manejarErro($nivel, $mensagem, $arquivo, $linha)
    {
        self::renderizarTela($mensagem, $arquivo, $linha, debug_backtrace());
    }

  /**
     * 🛠️ AS FUNÇÕES DO MOTOR DE PARSING
     */
  
  /**
     * SCORPION: Função que organiza nossos comentários e documentação.
     * JAPURA: Extrai as tags Better Comments e formata para HTML.
     */
    public static function parsearComentarios($codigo)
    {
        $saidaHtml = "";

        // NOTA: Expressão regular para encontrar as tags dentro dos comentários
        $padrao = "/(SCORPION|JAPURA|ICOARACI|ALERTA|AVISO|NOTA|TODO): (.*)/";

        if (preg_match_all($padrao, $codigo, $coincidencias, PREG_SET_ORDER)) {
            foreach ($coincidencias as $item) {
                $tag = $item[1];
                $texto = $item[2];
                $cor = self::obterCorTag($tag);

                $saidaHtml .= "<div style='margin-bottom: 5px;'>
                    <b style='color: $cor; background: rgba(0,0,0,0.3); padding: 2px 5px;'>$tag</b>: 
                    <span style='color: #ccc;'>$texto</span>
                </div>";
            }
        }

        return $saidaHtml ?: "Nenhuma tag de documentação encontrada neste arquivo.";
    }
  
  /**
     * NOTA: Define as cores baseadas no seu JSON do Better Comments.
     */
    private static function obterCorTag($tag)
    {
        $cores = [
            'SCORPION' => '#18bc9c',
            'JAPURA'   => '#e74c3c',
            'ICOARACI' => '#3498db',
            'ALERTA'   => '#FF2D00',
            'AVISO'    => '#FFCC00',
            'NOTA'     => '#f7d0f0',
            'TODO'     => '#FF8C00'
        ];
        return $cores[$tag] ?? '#ffffff';
    }
  
  /**
     * ICOARACI: O "Front-end" do erro. Aqui lemos o arquivo e processamos as tags.
     */
    private static function renderizarTela($mensagem, $arquivo, $linha, $rastros)
    {
        // NOTA: Limpa qualquer saída anterior
        if (ob_get_length()) ob_end_clean();

        $conteudoArquivo = file_get_contents($arquivo);
        $documentacao = self::parsearComentarios($conteudoArquivo);

        // AVISO: Estilização inline para funcionar em qualquer lugar sem CSS externo.
        echo "<div style='background: #1e1e1e; color: #d4d4d4; padding: 20px; font-family: monospace;'>";
        echo "<h1 style='color: #e74c3c;'>ÉGUA DO ERRO!</h1>";
        echo "<p style='background: #2d2d2d; padding: 10px; border-left: 5px solid #FF2D00;'><strong>MENSAGEM:</strong> $mensagem</p>";
        echo "<p><strong>ARQUIVO:</strong> $arquivo na linha <strong>$linha</strong></p>";

        echo "<h3>DOCUMENTAÇÃO DO ARQUIVO (Tags Scorpion):</h3>";
        echo "<div style='background: #111; padding: 15px; border: 1px solid #444;'>";
        echo $documentacao;
        echo "</div>";

        echo "</div>";
        exit;
    }
}
