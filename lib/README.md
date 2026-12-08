# Bibliotecas (sem Composer)

Este projeto **não usa Composer**. As bibliotecas devem ser colocadas manualmente nesta pasta.

## FPDF (obrigatório para gerar PDFs de dietas)

1. Baixe o FPDF em: https://www.fpdf.org/en/download.php
2. Extraia o arquivo `fpdf.php` (e a pasta `font/` se quiser fontes extras)
3. Coloque `fpdf.php` nesta pasta (`lib/fpdf.php`)

## PHPMailer (opcional - para envio de e-mails)

1. Baixe em: https://github.com/PHPMailer/PHPMailer
2. Coloque os arquivos principais em `lib/PHPMailer/`

## PhpSpreadsheet (opcional - para relatórios Excel)

1. Baixe em: https://github.com/PHPOffice/PhpSpreadsheet
2. Coloque em `lib/PhpSpreadsheet/`

Após colocar os arquivos, o sistema funcionará normalmente sem Composer.
