# egua-do-erro
# 🐎 EguaDoErro — O Depurador do Norte

O **EguaDoErro** é o módulo de monitorização e tratamento de falhas do **Ecossistema Scorpion**. Ele foi projetado para transformar erros PHP crus em informações úteis e visualmente organizadas, utilizando a identidade visual do padrão **JAPURA**.

---

## ✨ Diferenciais Técnicos

- **Parser de Tags em Tempo Real:** Extrai e estiliza tags como `SCORPION`, `JAPURA` e `ICOARACI` diretamente dos comentários do código fonte durante um erro.
- **Híbrido (Debug vs Produção):** Oferece um motor de stack trace completo para desenvolvimento e o método `gritar()` para páginas de erro elegantes (404, 500) em produção.
- **DNA Regional:** Mensagens e interface adaptadas com a força da cultura paraense.

## 🛠️ Instalação via Docas

No seu `docas.json` central:
```json
"require": {
    "snahar/egua-do-erro": "1.0.0"
}
```
---

## 📖 Como Usar
1. Ativando o Motor de Debug
Ideal para o seu ficheiro de entrada (index.php), capturando qualquer erro inesperado:
```
use EguaDoErro\Motor;

Motor::ativar();
```
2. Disparando Erros Amigáveis (Gritar)
Utilize quando precisar interromper o fluxo com uma resposta HTTP específica:
```
// Dispara um erro 404 personalizado
Motor::gritar(404, "Não encontramos este caminho no Marajó.");

// Dispara um erro 500 (Erro Interno)
Motor::gritar(500, "O motor IcoaraciDB falhou ao conectar.");
```
---

## 🎨 Cores das Tags (Better Comments)
O motor reconhece e colore automaticamente:

    SCORPION: Verde Turquesa (#18bc9c)

    JAPURA: Azul (#3498db)

    ICOARACI: Laranja (#f39c12)

    ALERTA: Vermelho (#e74c3c)
    
---

Desenvolvido por Sérgio Nahar 🦂 — Engenharia de Software com foco em resiliência.

