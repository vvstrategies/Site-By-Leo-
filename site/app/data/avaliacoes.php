<?php
/**
 * Avaliações do Google da BY LEO (ex-Mint). ESQUELETO: 'itens' vazio até o B2/B3 importar de
 * _handoff/dados/avaliacoes.json (texto fiel; as 6 em espanhol usam text_en; NÃO publicar a que cita concorrente).
 * 'nota' e 'total' ficam vazios até o Leo confirmar (FICHA: GBP 5.0 / 29 hoje, mas o painel mostra "Temporarily closed").
 *
 * ATENÇÃO: as funções só existem depois de chamar data('avaliacoes') uma vez (ex.: no topo do partial/página).
 * Uso:  data('avaliacoes')['itens']  ·  avaliacoes_todas() · avaliacoes_destaques(?int) · avaliacoes_por_servico(string, ?int)
 *       avaliacoes_resumo() · avaliacoes_perfil_url()
 * Campos de cada item: id, nome, iniciais, estrelas, mesAno (data relativa do Google em 18/11/2026), texto (fiel, parágrafos unidos),
 * trecho (opcional: recorte fiel com "…" para cartões curtos da home), destaque, mural (cartão do mural de vídeos), servicos[] (slugs EN de app/data/servicos.php).
 * Fora de propósito: avaliação que cita concorrente (Lauren M.), em espanhol (tradução automática) e sem texto.
 */
if (!function_exists('avaliacoes_todas')) {
    /** Todas as avaliações com texto. */
    function avaliacoes_todas(bool $comAntigos = true): array
    {
        $itens = data('avaliacoes')['itens'] ?? [];
        if ($comAntigos) {
            return $itens;
        }
        return $itens;
    }

    /** Só os destaques (para fitas curtas e páginas de serviço). $limite opcional. */
    function avaliacoes_destaques(?int $limite = null): array
    {
        $r = array_values(array_filter(avaliacoes_todas(false), fn ($a) => $a['destaque']));
        return $limite ? array_slice($r, 0, $limite) : $r;
    }

    /** Avaliações cujo texto cita o serviço (slug de app/data/servicos.php); destaques primeiro. */
    function avaliacoes_por_servico(string $slug, ?int $limite = null): array
    {
        $r = array_values(array_filter(avaliacoes_todas(false), fn ($a) => in_array($slug, $a['servicos'], true)));
        usort($r, fn ($a, $b) => (int) $b['destaque'] <=> (int) $a['destaque']);
        return $limite ? array_slice($r, 0, $limite) : $r;
    }

    /** Resumo do perfil: nota, total, quantidade com texto. */
    function avaliacoes_resumo(): array
    {
        $d = data('avaliacoes');
        return ['nota' => $d['nota'], 'total' => $d['total'], 'comTexto' => count($d['itens'])];
    }

    /** Índice estável (0–7) da cor do avatar, derivado do nome (crc32 do nome sem acento/caixa); paleta em avaliacoes.css (.av-0 a .av-7). */
    function avaliacao_cor(string $nome): int
    {
        $n = mb_strtolower(trim($nome));
        $n = strtr($n, ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c']);
        return crc32($n) % 8;
    }

    /** Cores (índices 0–7) para uma lista de avaliações: a do nome, pulando para a seguinte se repetir a do vizinho (inclui a emenda da fita). Determinístico. */
    function avaliacao_cores(array $itens): array
    {
        $r = [];
        foreach ($itens as $i => $a) {
            $c = avaliacao_cor($a['nome']);
            if ($i > 0 && $c === $r[$i - 1]) {
                $c = ($c + 1) % 8;
            }
            $r[$i] = $c;
        }
        $n = count($r);
        if ($n > 2 && $r[$n - 1] === $r[0]) {
            $r[$n - 1] = ($r[$n - 1] + 1) % 8;
            if ($r[$n - 1] === $r[$n - 2]) {
                $r[$n - 1] = ($r[$n - 1] + 1) % 8;
            }
        }
        return $r;
    }

    /** Nome para exibir: nome só com a inicial ("S.") vira "Customer S."; não inventa nome. */
    function avaliacao_nome_exibido(array $a): string
    {
        return mb_strlen(rtrim($a['nome'], '. ')) < 2 ? 'Customer ' . rtrim($a['nome'], ' ') : $a['nome'];
    }

    /** Link do perfil no Google Maps (sem parâmetros de rastreio). */
    function avaliacoes_perfil_url(): string
    {
        return data('avaliacoes')['perfil'];
    }
}

return [
    'nota' => '',
    'total' => 0,
    'perfil' => 'https://share.google/rUZePHsBiaJQlCpaK',
    'itens' => [
    ['id' => 'g01', 'nome' => 'William S.', 'iniciais' => 'WS', 'estrelas' => 5, 'mesAno' => '1 month ago', 'texto' => 'Hired their service twice (for some mattresses and some other furnitures that I have at my house) and the results were amazing, Leo was very helpful and knowledgeable, also very attentive! Would definitely recommend to anyone! Prices were good too!', 'destaque' => true, 'mural' => false, 'servicos' => ['mattress-cleaning', 'upholstery-cleaning']],
    ['id' => 'g02', 'nome' => 'Lichelle W.', 'iniciais' => 'LW', 'estrelas' => 5, 'mesAno' => '3 months ago', 'texto' => 'I couldn’t be happier with the service! They cleaned all of the carpets in our bedrooms and our sectional sofa, and the results were incredible. The technician was extremely thorough, professional, and paid great attention to every detail. I was especially impressed with the sectional. We have a dog, and there was so much embedded pet hair that I thought would never come out. He took the time to remove it all, and the sofa looks and feels like new again. It’s hard to find someone who truly takes pride in their work, but it definitely shows here. I highly recommend this company to anyone looking for quality carpet and upholstery cleaning. I’ll definitely be using them again!', 'trecho' => '… We have a dog, and there was so much embedded pet hair that I thought would never come out. He took the time to remove it all, and the sofa looks and feels like new again.', 'destaque' => false, 'mural' => false, 'servicos' => ['carpet-cleaning', 'upholstery-cleaning']],
    ['id' => 'g03', 'nome' => 'R G', 'iniciais' => 'RG', 'estrelas' => 5, 'mesAno' => '4 months ago', 'texto' => 'I saw this company online and didn’t know what to expect. From the minute I first messaged I knew they were going to be good - fast reply, very communicative and punctual. Leonardo was super friendly, polite, and informative throughout the entire process. The carpet cleaning was done thoroughly, efficiently, and in a timely manner. The price was also very reasonable. He even helped me move a few items out of the way, which I really appreciated. His professionalism and willingness to help made the experience even better. Thank you for the excellent service! I will definitely use this company again for future carpet cleaning and would highly recommend Leonardo to others.', 'trecho' => '… From the minute I first messaged I knew they were going to be good - fast reply, very communicative and punctual. Leonardo was super friendly, polite, and informative throughout the entire process. The carpet cleaning was done thoroughly, efficiently, and in a timely manner. …', 'destaque' => false, 'mural' => false, 'servicos' => ['carpet-cleaning']],
    ['id' => 'g04', 'nome' => 'Elida T.', 'iniciais' => 'ET', 'estrelas' => 5, 'mesAno' => '3 months ago', 'texto' => 'Excellent service! Leo did an amazing job cleaning our carpet. Everything looks fresh, clean, and like new again. He was professional, friendly, careful with our furniture, and paid great attention to detail. The whole process was easy and the results exceeded my expectations. I highly recommend Mint Carpet & Upholstery Cleaning and will definitely use them again!', 'trecho' => 'Excellent service! Leo did an amazing job cleaning our carpet. Everything looks fresh, clean, and like new again. He was professional, friendly, careful with our furniture, and paid great attention to detail. …', 'destaque' => false, 'mural' => false, 'servicos' => []],
    ['id' => 'g05', 'nome' => 'Sara P.', 'iniciais' => 'SP', 'estrelas' => 5, 'mesAno' => '3 months ago', 'texto' => '5 star!! I am a very discerning client. Please hire this company you will NOT be disappointed. On time, works very hard, has attention to detail, and is very thorough. House smells amazingly clean and fresh!!! Thank you!!!', 'destaque' => true, 'mural' => false, 'servicos' => []],
    ['id' => 'g06', 'nome' => 'Ludmilla D.', 'iniciais' => 'LD', 'estrelas' => 5, 'mesAno' => '10 months ago', 'texto' => 'Excellent upholstery cleaning service. He did a couch wash for me and the results were impressive — the couch looks fresh, clean, and like new again. Very professional, punctual, and clearly knows what he’s doing. Took the time to explain the process and was careful with the fabric. I really appreciated the attention to detail and how respectful he was of my home. Highly recommend for anyone needing quality upholstery cleaning.', 'trecho' => 'Excellent upholstery cleaning service. He did a couch wash for me and the results were impressive — the couch looks fresh, clean, and like new again. Very professional, punctual, and clearly knows what he’s doing. …', 'destaque' => false, 'mural' => false, 'servicos' => ['upholstery-cleaning']],
    ['id' => 'g07', 'nome' => 'Luisa V.', 'iniciais' => 'LV', 'estrelas' => 5, 'mesAno' => '5 months ago', 'texto' => 'Leo provided wonderful service; he was attentive and helpful, and he went above and beyond our expectations. He treated our carpets to deal with pet hair. That was great!', 'destaque' => true, 'mural' => true, 'servicos' => ['area-rug-cleaning']],
    ['id' => 'g08', 'nome' => 'Corey D.', 'iniciais' => 'CD', 'estrelas' => 5, 'mesAno' => '6 months ago', 'texto' => 'Excellent service from start to finish. He was quick, efficient, professional, and cleaned up everything afterward. The carpets came out looking great, he was able to remove existing stains and noticeable pet wear and tear that I honestly didn’t think would come out. Highly recommend and would absolutely use again.', 'trecho' => 'Excellent service from start to finish. He was quick, efficient, professional, and cleaned up everything afterward. The carpets came out looking great, he was able to remove existing stains and noticeable pet wear and tear that I honestly didn’t think would come out. …', 'destaque' => false, 'mural' => false, 'servicos' => ['area-rug-cleaning', 'carpet-cleaning']],
    ['id' => 'g09', 'nome' => 'Daniele G.', 'iniciais' => 'DG', 'estrelas' => 5, 'mesAno' => '11 months ago', 'texto' => 'Excellent service! The team was super friendly, professional, and punctual. The technician explained everything clearly before starting, which I really appreciated. My carpet and couch look so much cleaner and smell amazing. They even removed old stains I thought were impossible to get out. You can tell they genuinely care about quality and customer satisfaction. I definitely recommend them! ✨', 'trecho' => 'Excellent service! The team was super friendly, professional, and punctual. The technician explained everything clearly before starting, which I really appreciated. My carpet and couch look so much cleaner and smell amazing. They even removed old stains I thought were impossible to get out. …', 'destaque' => false, 'mural' => false, 'servicos' => []],
    ['id' => 'g10', 'nome' => 'Jonathan A.', 'iniciais' => 'JA', 'estrelas' => 5, 'mesAno' => '9 months ago', 'texto' => 'Leo was really great to work with. I had an 8x10 carpet roughly 5 years old and it was in bad shape but he fully restored it. The areas that were most walked on look new! I had a small side favor to ask of Leo: there was one small stain in the passenger seat of my car. I asked if he could remove it, he said no problem, and then he went above what was asked, not only removing the stain but vacuuming the interior (it\'s a small car). I was very happy with the rug results and for helping with the car interior. This is an excellent service I\'ll keep saved for the future and would highly recommend.', 'trecho' => 'Leo was really great to work with. I had an 8x10 carpet roughly 5 years old and it was in bad shape but he fully restored it. The areas that were most walked on look new! …', 'destaque' => false, 'mural' => false, 'servicos' => ['carpet-cleaning', 'upholstery-cleaning']],
    ['id' => 'g11', 'nome' => 'Juliana S.', 'iniciais' => 'JS', 'estrelas' => 5, 'mesAno' => '11 months ago', 'texto' => 'l am extremely satisfied with the service! From the very first contact, the team was professional and helpful. They arrived at the scheduled time, explained the entire process, and did an amazing job cleaning my carpet, which had some tough stains. The result exceeded my expectations — it now smells fresh and looks brand new. This company truly delivers quality and care. I highly recommend them to anyone looking for a reliable carpet cleaning service.', 'trecho' => '… They arrived at the scheduled time, explained the entire process, and did an amazing job cleaning my carpet, which had some tough stains. The result exceeded my expectations — it now smells fresh and looks brand new. …', 'destaque' => false, 'mural' => false, 'servicos' => []],
    ['id' => 'g12', 'nome' => 'Jeri H.', 'iniciais' => 'JH', 'estrelas' => 5, 'mesAno' => '8 months ago', 'texto' => 'He was so accommodating!!! I asked for him to do a a few rooms but when he came I asked if he could do the whole house and he said he could. He was very pleasant to work with. The carpet looks great and the house smells really good. I am very pleased!!!', 'destaque' => true, 'mural' => false, 'servicos' => ['carpet-cleaning']],
    ['id' => 'g13', 'nome' => 'Paula C.', 'iniciais' => 'PC', 'estrelas' => 5, 'mesAno' => '11 months ago', 'texto' => 'I had a pretty good experience with this carpet cleaning company! They were punctual and extremely thorough. My couch and rug look brand-new again, and I was shocked they were able to remove stains I thought were not really removable. The technician was super nice and friendly, explained the process, and took great care with my home. I ended up even cleaning my mattresses as well and it was very worth it. I highly recommend them to anyone looking for high-quality, reliable carpet or any upholstery cleaning.', 'trecho' => '… They were punctual and extremely thorough. My couch and rug look brand-new again, and I was shocked they were able to remove stains I thought were not really removable. The technician was super nice and friendly, explained the process, and took great care with my home. …', 'destaque' => false, 'mural' => false, 'servicos' => ['mattress-cleaning', 'upholstery-cleaning']],
    ['id' => 'g14', 'nome' => 'Christian R.', 'iniciais' => 'CR', 'estrelas' => 5, 'mesAno' => '6 months ago', 'texto' => 'Really friendly service , dedicated to his Job Leo really took care of me and listen to my concerns my couch looks amazing', 'destaque' => true, 'mural' => true, 'servicos' => ['upholstery-cleaning']],
    ['id' => 'g15', 'nome' => 'Keishla G.', 'iniciais' => 'KG', 'estrelas' => 5, 'mesAno' => '9 months ago', 'texto' => 'We have utilize this company twice to clean our sectional and they never disappoint. Very professional, super kind and very fast response. Definitely recommend.', 'destaque' => true, 'mural' => true, 'servicos' => ['upholstery-cleaning']],
    ['id' => 'g16', 'nome' => 'Kelsey M.', 'iniciais' => 'KM', 'estrelas' => 5, 'mesAno' => '9 months ago', 'texto' => 'Leo did such a phenomenal job! I’ve had our upholstery cleaned before, but never to this extent. He was so diligent and really put in a lot of hard work to get old stains out and make our furniture look brand new! Best upholstery/carpet cleaning service I’ve ever used.', 'destaque' => true, 'mural' => false, 'servicos' => ['mattress-cleaning', 'upholstery-cleaning']],
    ['id' => 'g17', 'nome' => 'Laura S.', 'iniciais' => 'LS', 'estrelas' => 5, 'mesAno' => '11 months ago', 'texto' => 'Wow, mint cleaners did a Fantastic job making my carpet, couches and chairs look, feel and smell incredible! They were Reasonably priced,polite, on time and very knowledgeable. I would recommend them to anyone.', 'destaque' => false, 'mural' => false, 'servicos' => ['carpet-cleaning', 'upholstery-cleaning']],
    ['id' => 'g18', 'nome' => 'Zak S.', 'iniciais' => 'ZS', 'estrelas' => 5, 'mesAno' => '6 months ago', 'texto' => 'Responded quickly. Arrived as scheduled. Thoroughly cleaned. Definitely recommend!', 'destaque' => true, 'mural' => true, 'servicos' => []],
    ['id' => 'g19', 'nome' => 'Marcos L.', 'iniciais' => 'ML', 'estrelas' => 5, 'mesAno' => '10 months ago', 'texto' => 'We had a spill accident on one of our rooms and we had an excellent result using Mint Carpet services! Leonardo was on time and efficient!! Will definitely use them again!!!', 'destaque' => false, 'mural' => false, 'servicos' => []],
    ['id' => 'g20', 'nome' => 'Hector S.', 'iniciais' => 'HS', 'estrelas' => 5, 'mesAno' => '8 months ago', 'texto' => 'Professional Educated Trustworthy. Definitely 5 💫💫💫💫💫 Will recommend to anyone that ask…', 'destaque' => true, 'mural' => true, 'servicos' => ['upholstery-cleaning']],
    ],
];
