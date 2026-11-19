<?php
/**
 * Ajustes visuais dos cartões da seção "Why BY LEO" (≥ 640px, cartões horizontais).
 * 'campos': o que a página /ajustes/cards deixa mexer (rótulo, grupo, mín, máx, passo, unidade).
 * 'padrao': valores de fábrica por cartão (0 = Leo, 1 = carpete, 2 = prancheta). Cartões 0 e 2 têm a foto à esquerda
 *           (lado invertido): as medidas de foto, esmaecimento e texto continuam contadas a partir do lado do texto.
 * Os valores salvos pelo João na página ficam em app/data/por-que-ajustes.json e têm prioridade.
 * Leitura: por_que_ajustes() (abaixo); o partial home/por-que.php escreve tudo como variáveis CSS inline.
 */
$campos = [
    'img-l'  => ['Recuo da foto (medido do lado do texto)', 'Foto', 0, 90, 1, '%'],
    'img-w'  => ['Largura da foto', 'Foto', 20, 140, 1, '%'],
    'img-x'  => ['Foco horizontal', 'Foto', 0, 100, 1, '%'],
    'img-y'  => ['Foco vertical', 'Foto', 0, 100, 1, '%'],
    'img-f'  => ['Suavizar a borda da foto (lado do texto)', 'Foto', 0, 60, 1, '%'],
    'veu-a'  => ['Escuro sólido até', 'Esmaecimento', 0, 100, 1, '%'],
    'veu-b'  => ['Esmaecimento termina em', 'Esmaecimento', 0, 100, 1, '%'],
    'veu-o'  => ['Força do escuro', 'Esmaecimento', 0.3, 1, 0.01, ''],
    'blur'   => ['Desfoque da transição', 'Esmaecimento', 0, 30, 1, 'px'],
    'blur-a' => ['Desfoque começa a sumir em', 'Esmaecimento', 0, 100, 1, '%'],
    'blur-b' => ['Desfoque some em', 'Esmaecimento', 0, 100, 1, '%'],
    'txt-w'  => ['Largura do texto', 'Texto', 40, 90, 1, '%'],
    'sms-x'  => ['Balão: horizontal (a partir da borda da foto)', 'Balão', -200, 500, 1, 'px'],
    'sms-y'  => ['Balão: vertical (a partir do topo; negativo = acima do card)', 'Balão', -160, 220, 1, 'px'],
    'sms-w'  => ['Balão: largura', 'Balão', 100, 280, 1, 'px'],
    'sms-fs' => ['Balão: tamanho do texto', 'Balão', 10, 16, 0.5, 'px'],
];
$base = ['img-l' => 38, 'img-w' => 82, 'img-x' => 50, 'img-y' => 50, 'img-f' => 22, 'veu-a' => 44, 'veu-b' => 100, 'veu-o' => 1,
         'blur' => 14, 'blur-a' => 46, 'blur-b' => 68, 'txt-w' => 64];

return [
    'campos' => $campos,
    'padrao' => [
        ['img-l' => 54, 'img-w' => 46, 'img-x' => 14, 'img-y' => 27, 'img-f' => 30, 'veu-a' => 50, 'veu-b' => 72, 'veu-o' => 1,
         'blur' => 14, 'blur-a' => 50, 'blur-b' => 62, 'txt-w' => 59, 'sms-x' => 58, 'sms-y' => -46, 'sms-w' => 178, 'sms-fs' => 12.5],
        $base,
        $base,
    ],
];
