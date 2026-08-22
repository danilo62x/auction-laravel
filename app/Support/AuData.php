<?php

namespace App\Support;

/**
 * Martelo — dados fictícios da casa de leilões.
 *
 * Porte 1:1 de `auction/react/src/data/mock.ts`. As sementes são as mesmas, o
 * PRNG é o mesmo LCG (`s = (s * 1664525 + 1013904223) >>> 0`) semeado pelo mesmo
 * `imgHash`, e a montagem segue a mesma ordem — então pregões, lotes, lances,
 * tetos automáticos e arremates saem idênticos aos do React.
 *
 * Invariantes preservadas:
 *  - **nada de preço atual gravado no lote**: o preço vem sempre do maior lance
 *    não cancelado (derivado no cliente, em `resources/js/app.js`);
 *  - as datas são relativas ao instante da requisição, para o cronômetro, o
 *    "encerrando hoje" e os pregões encerrados continuarem coerentes;
 *  - o preço de reserva nunca é revelado ao participante — só decide se o lote
 *    encerra arrematado ou sem venda;
 *  - imagens sempre por semente determinística (Unsplash), nunca picsum.photos.
 */
class AuData
{
    /** Participante que representa o visitante da demonstração ("Meus lances"). */
    public const VISITOR_BIDDER_ID = 1;

    /** A semente é refeita quando o dado guardado passa de 4 horas. */
    public const SEED_TTL_MS = 14400000;

    // ---- Imagens ---------------------------------------------------------
    // Conjuntos Unsplash curados (IDs já verificados no monorepo).
    // Nunca use picsum.photos: a URL é determinística por semente.

    /** @var array<string,array<int,string>> */
    private const IMG = [
        'work' => [
            '1497366216548-37526070297c',
            '1497366811353-6870744d04b2',
            '1542744173-8e7e53415bb0',
            '1568992687947-868a62a9f521',
            '1521737711867-e3b97375f902',
            '1504384308090-c894fdcc538d',
            '1560264280-88b68371db39',
            '1486312338219-ce68d2c6f44d',
            '1521791136064-7986c2920216',
            '1560472354-b33ff0c44a43',
            '1516321318423-f06f85e504b3',
            '1600880292203-757bb62b4baf',
        ],
        'city' => ['1477959858617-67f85cf4f1df', '1496568816309-51d7c20e3b21', '1480714378408-67cf0d13bc1b'],
        'people' => [
            '1500648767791-00dcc994a43e',
            '1494790108377-be9c29b29330',
            '1507003211169-0a1dd7228f2d',
            '1438761681033-6461ffad8d80',
            '1633332755192-727a05c4013d',
            '1573496359142-b8d87734a5a2',
        ],
    ];

    /** @var array<string,mixed> */
    private static array $cache = [];

    /** Instante da requisição, em ms — congelado para os dados saírem coerentes. */
    private static ?int $now = null;

    // =====================================================================
    // Sementes — os mesmos literais de mock.ts
    // =====================================================================

    /** @var array<int,array<string,mixed>> */
    private const CATEGORY_SEEDS = [
        [
            'id' => 1,
            'slug' => 'veiculos',
            'name' => 'Veículos',
            'icon' => 'truck',
            'color' => '#465fff',
        ],
        [
            'id' => 2,
            'slug' => 'imoveis',
            'name' => 'Imóveis',
            'icon' => 'home',
            'color' => '#12b76a',
        ],
        [
            'id' => 3,
            'slug' => 'maquinas',
            'name' => 'Máquinas e equipamentos',
            'icon' => 'wrench',
            'color' => '#f79009',
        ],
        [
            'id' => 4,
            'slug' => 'eletronicos',
            'name' => 'Eletrônicos e informática',
            'icon' => 'cpu',
            'color' => '#0ba5ec',
        ],
        [
            'id' => 5,
            'slug' => 'arte',
            'name' => 'Arte e colecionáveis',
            'icon' => 'palette',
            'color' => '#7a5af8',
        ],
        [
            'id' => 6,
            'slug' => 'joias',
            'name' => 'Joias e relógios',
            'icon' => 'gem',
            'color' => '#f04438',
        ],
    ];

    /** @var array<int,array<string,mixed>> */
    private const AUCTIONEER_SEEDS = [
        [
            'id' => 1,
            'name' => 'Cláudia Bertelli',
            'registration' => 'JUCESP 1.284',
            'avatar' => ['@av', 'claudia-leiloeira'],
            'phone' => '(11) 3255-4180',
        ],
        [
            'id' => 2,
            'name' => 'Rogério Sampaio',
            'registration' => 'JUCERJA 0947',
            'avatar' => ['@av', 'rogerio-leiloeiro'],
            'phone' => '(21) 3512-7744',
        ],
        [
            'id' => 3,
            'name' => 'Helena Vasques',
            'registration' => 'JUCEMG 0612',
            'avatar' => ['@av', 'helena-leiloeira'],
            'phone' => '(31) 3271-9080',
        ],
    ];

    /**
     * O participante 1 é o visitante da demonstração: é dele a página "Meus lances".
     *
     * @var array<int,array<string,mixed>>
     */
    private const BIDDER_SEEDS = [
        [
            'id' => 1,
            'name' => 'Bruno Salgado',
            'email' => 'bruno.salgado@exemplo.com',
            'avatar' => ['@av', 'bruno'],
            'document' => '327.***.***-08',
            'joinedAt' => ['@dayAt', -410, 15],
            'limit' => 250000,
            'blocked' => false,
            'auctionIds' => [1, 2, 3, 4, 5],
        ],
        [
            'id' => 2,
            'name' => 'Marina Duarte',
            'email' => 'marina.duarte@exemplo.com',
            'avatar' => ['@av', 'marina'],
            'document' => '190.***.***-44',
            'joinedAt' => ['@dayAt', -380, 15],
            'limit' => 400000,
            'blocked' => false,
            'auctionIds' => [1, 2, 4],
        ],
        [
            'id' => 3,
            'name' => 'Otávio Lins',
            'email' => 'otavio.lins@exemplo.com',
            'avatar' => ['@av', 'otavio'],
            'document' => '045.***.***-71',
            'joinedAt' => ['@dayAt', -355, 15],
            'limit' => null,
            'blocked' => false,
            'auctionIds' => [1, 2, 3, 5],
        ],
        [
            'id' => 4,
            'name' => 'Patrícia Rangel',
            'email' => 'patricia.rangel@exemplo.com',
            'avatar' => ['@av', 'patricia'],
            'document' => '766.***.***-19',
            'joinedAt' => ['@dayAt', -340, 15],
            'limit' => 180000,
            'blocked' => false,
            'auctionIds' => [1, 4],
        ],
        [
            'id' => 5,
            'name' => 'Transportes Vega Ltda.',
            'email' => 'compras@vegatransportes.com.br',
            'avatar' => ['@av', 'vega'],
            'document' => '12.***.***/0001-60',
            'joinedAt' => ['@dayAt', -300, 15],
            'limit' => 900000,
            'blocked' => false,
            'auctionIds' => [1, 3, 5],
        ],
        [
            'id' => 6,
            'name' => 'Ricardo Bittencourt',
            'email' => 'ricardo.bitt@exemplo.com',
            'avatar' => ['@av', 'ricardo'],
            'document' => '553.***.***-27',
            'joinedAt' => ['@dayAt', -288, 15],
            'limit' => 120000,
            'blocked' => false,
            'auctionIds' => [1, 2],
        ],
        [
            'id' => 7,
            'name' => 'Amanda Peixoto',
            'email' => 'amanda.peixoto@exemplo.com',
            'avatar' => ['@av', 'amanda'],
            'document' => '812.***.***-93',
            'joinedAt' => ['@dayAt', -265, 15],
            'limit' => null,
            'blocked' => false,
            'auctionIds' => [2, 4, 5],
        ],
        [
            'id' => 8,
            'name' => 'Núcleo Digital ME',
            'email' => 'financeiro@nucleodigital.com.br',
            'avatar' => ['@av', 'nucleo'],
            'document' => '27.***.***/0001-05',
            'joinedAt' => ['@dayAt', -240, 15],
            'limit' => 90000,
            'blocked' => false,
            'auctionIds' => [2, 4],
        ],
        [
            'id' => 9,
            'name' => 'Sérgio Kawano',
            'email' => 'sergio.kawano@exemplo.com',
            'avatar' => ['@av', 'sergio'],
            'document' => '338.***.***-52',
            'joinedAt' => ['@dayAt', -233, 15],
            'limit' => 300000,
            'blocked' => false,
            'auctionIds' => [1, 2, 5],
        ],
        [
            'id' => 10,
            'name' => 'Letícia Moraes',
            'email' => 'leticia.moraes@exemplo.com',
            'avatar' => ['@av', 'leticia'],
            'document' => '921.***.***-36',
            'joinedAt' => ['@dayAt', -210, 15],
            'limit' => 75000,
            'blocked' => false,
            'auctionIds' => [2, 4],
        ],
        [
            'id' => 11,
            'name' => 'Construtora Aroeira',
            'email' => 'licitacoes@aroeira.eng.br',
            'avatar' => ['@av', 'aroeira'],
            'document' => '08.***.***/0001-77',
            'joinedAt' => ['@dayAt', -190, 15],
            'limit' => 2000000,
            'blocked' => false,
            'auctionIds' => [3, 5],
        ],
        [
            'id' => 12,
            'name' => 'Fernando Quirino',
            'email' => 'fernando.quirino@exemplo.com',
            'avatar' => ['@av', 'fernando'],
            'document' => '407.***.***-11',
            'joinedAt' => ['@dayAt', -176, 15],
            'limit' => 150000,
            'blocked' => false,
            'auctionIds' => [1, 5],
        ],
        [
            'id' => 13,
            'name' => 'Juliana Bastos',
            'email' => 'juliana.bastos@exemplo.com',
            'avatar' => ['@av', 'juliana'],
            'document' => '654.***.***-80',
            'joinedAt' => ['@dayAt', -150, 15],
            'limit' => null,
            'blocked' => false,
            'auctionIds' => [2, 3, 4],
        ],
        [
            'id' => 14,
            'name' => 'Metalúrgica Prisma',
            'email' => 'suprimentos@prismametal.com.br',
            'avatar' => ['@av', 'prisma'],
            'document' => '31.***.***/0001-42',
            'joinedAt' => ['@dayAt', -128, 15],
            'limit' => 650000,
            'blocked' => false,
            'auctionIds' => [3, 5],
        ],
        [
            'id' => 15,
            'name' => 'Diogo Menezes',
            'email' => 'diogo.menezes@exemplo.com',
            'avatar' => ['@av', 'diogo'],
            'document' => '277.***.***-64',
            'joinedAt' => ['@dayAt', -97, 15],
            'limit' => 60000,
            'blocked' => true,
            'auctionIds' => [1, 2],
        ],
        [
            'id' => 16,
            'name' => 'Vanessa Aguiar',
            'email' => 'vanessa.aguiar@exemplo.com',
            'avatar' => ['@av', 'vanessa'],
            'document' => '133.***.***-29',
            'joinedAt' => ['@dayAt', -74, 15],
            'limit' => 210000,
            'blocked' => false,
            'auctionIds' => [1, 3, 4],
        ],
        [
            'id' => 17,
            'name' => 'Império Antiguidades',
            'email' => 'contato@imperioantiguidades.com.br',
            'avatar' => ['@av', 'imperio'],
            'document' => '19.***.***/0001-38',
            'joinedAt' => ['@dayAt', -52, 15],
            'limit' => 320000,
            'blocked' => false,
            'auctionIds' => [4],
        ],
        [
            'id' => 18,
            'name' => 'Thiago Furtado',
            'email' => 'thiago.furtado@exemplo.com',
            'avatar' => ['@av', 'thiago'],
            'document' => '588.***.***-05',
            'joinedAt' => ['@dayAt', -21, 15],
            'limit' => 45000,
            'blocked' => false,
            'auctionIds' => [2, 3],
        ],
    ];

    /** @var array<int,array<string,mixed>> */
    private const AUCTION_SEEDS = [
        [
            'id' => 1,
            'slug' => 'frota-executiva-renovacao',
            'title' => 'Frota executiva — renovação anual',
            'description' => 'Veículos de diretoria e apoio operacional desmobilizados por uma companhia de logística do interior paulista. Todos com manutenção feita em concessionária, laudo cautelar recente e documentação livre de restrição financeira.',
            'notice' => ['Os bens são vendidos no estado em que se encontram, sem garantia de funcionamento, cabendo ao interessado a vistoria prévia durante o período de visitação.', 'O arrematante paga o valor do lance acrescido de 5% de comissão do leiloeiro, devidos no ato do encerramento do lote.', 'A transferência de propriedade, os débitos de licenciamento do exercício corrente e eventuais multas posteriores à arrematação correm por conta do arrematante.', 'A desistência do arremate implica multa de 20% sobre o valor do lance, sem prejuízo da cobrança da comissão.'],
            'status' => 'aberto',
            'opensAt' => ['@dayAt', -5, 10],
            'closesAt' => ['@dayAt', 2, 21],
            'commissionPercent' => 5,
            'auctioneerId' => 1,
            'categoryIds' => [1, 3],
            'paymentTerms' => ['PIX ou transferência em até 24 horas após o encerramento do lote.', 'Cartão de crédito em até 6 vezes, com acréscimo de 2,9% ao mês.', 'Retirada liberada somente após a compensação integral do pagamento.'],
            'location' => 'Jundiaí/SP',
            'coverSeed' => 'pregao-frota',
        ],
        [
            'id' => 2,
            'slug' => 'tecnologia-e-escritorio',
            'title' => 'Tecnologia e mobiliário de escritório',
            'description' => 'Desmobilização do parque tecnológico de uma operadora de saúde que migrou para nuvem. Equipamentos com pouco uso, higienizados e testados pela equipe interna, com relatório de teste anexado a cada lote.',
            'notice' => ['Os equipamentos são vendidos sem sistema operacional licenciado e com os discos já sanitizados conforme política de descarte da vendedora.', 'A comissão do leiloeiro é de 6% sobre o valor da arrematação.', 'O prazo de retirada é de 10 dias corridos contados do pagamento; após esse prazo incide diária de armazenagem de R$ 45,00 por lote.', 'Não há garantia de peças de reposição nem de suporte do fabricante para os itens fora de linha.'],
            'status' => 'aberto',
            'opensAt' => ['@dayAt', -3, 9],
            'closesAt' => ['@dayAt', 6, 20],
            'commissionPercent' => 6,
            'auctioneerId' => 2,
            'categoryIds' => [3, 4],
            'paymentTerms' => ['Boleto bancário com vencimento em 2 dias úteis.', 'PIX à vista com 1,5% de desconto sobre o valor do lance.', 'Nota fiscal de venda emitida em nome do arrematante cadastrado, sem alteração de titularidade.'],
            'location' => 'Rio de Janeiro/RJ',
            'coverSeed' => 'pregao-tecnologia',
        ],
        [
            'id' => 3,
            'slug' => 'imoveis-e-terrenos',
            'title' => 'Imóveis e terrenos — carteira bancária',
            'description' => 'Imóveis retomados em processos de recuperação de crédito, com matrícula atualizada e certidão negativa de ônus disponível no edital. Visitação agendada com o corretor credenciado a partir da abertura do pregão.',
            'notice' => ['A venda é feita ad corpus, prevalecendo a descrição da matrícula sobre a área informada no anúncio.', 'A desocupação do imóvel, quando necessária, é de responsabilidade exclusiva do arrematante.', 'A comissão do leiloeiro é de 5% e o ITBI, o registro e as despesas de escritura correm por conta do comprador.', 'Débitos de IPTU e condomínio anteriores à arrematação são quitados pela vendedora até a data da imissão na posse.'],
            'status' => 'agendado',
            'opensAt' => ['@dayAt', 5, 10],
            'closesAt' => ['@dayAt', 12, 20],
            'commissionPercent' => 5,
            'auctioneerId' => 3,
            'categoryIds' => [2],
            'paymentTerms' => ['Pagamento à vista por transferência bancária em até 48 horas.', 'Financiamento aceito mediante carta de crédito aprovada antes do encerramento.', 'Sinal de 20% no ato e saldo em 30 dias para pagamento parcelado direto com a vendedora.'],
            'location' => 'São Paulo/SP',
            'coverSeed' => 'imovel-carteira',
        ],
        [
            'id' => 4,
            'slug' => 'arte-moderna-colecao-particular',
            'title' => 'Arte moderna — coleção particular',
            'description' => 'Acervo reunido entre 1968 e 2004 por um colecionador de Belo Horizonte. As peças foram catalogadas por curadoria independente e acompanham certificado de autenticidade quando emitido pelo artista ou pelo espólio.',
            'notice' => ['Cada peça acompanha laudo de conservação assinado pela curadoria responsável pelo acervo.', 'A comissão do leiloeiro é de 10% sobre o valor da arrematação, praxe do mercado de arte.', 'O transporte é de responsabilidade do arrematante e deve ser feito por transportadora especializada em obras de arte.', 'Peças com preço de reserva não atingido são recolhidas ao acervo e podem retornar em pregão futuro.'],
            'status' => 'encerrado',
            'opensAt' => ['@dayAt', -40, 10],
            'closesAt' => ['@dayAt', -30, 20],
            'commissionPercent' => 10,
            'auctioneerId' => 3,
            'categoryIds' => [5, 6],
            'paymentTerms' => ['Pagamento integral em até 3 dias úteis, por transferência bancária.', 'Retirada mediante apresentação de documento e comprovante de quitação.', 'Embalagem técnica cobrada à parte, conforme tabela da transportadora credenciada.'],
            'location' => 'Belo Horizonte/MG',
            'coverSeed' => 'pregao-arte',
        ],
        [
            'id' => 5,
            'slug' => 'maquinario-pesado-industrial',
            'title' => 'Maquinário pesado industrial',
            'description' => 'Encerramento das atividades de uma metalúrgica de médio porte no Vale do Paraíba. Máquinas em funcionamento até a data do inventário, com horímetro registrado e manuais originais.',
            'notice' => ['As máquinas foram desligadas na data do inventário e podem ser testadas mediante agendamento prévio com o depositário.', 'A comissão do leiloeiro é de 5% sobre o valor da arrematação.', 'O desmonte, o içamento e o transporte correm por conta e risco do arrematante, com equipe própria e ART recolhida.', 'Não há garantia quanto a componentes elétricos e eletrônicos, vendidos no estado.'],
            'status' => 'encerrado',
            'opensAt' => ['@dayAt', -75, 9],
            'closesAt' => ['@dayAt', -60, 18],
            'commissionPercent' => 5,
            'auctioneerId' => 1,
            'categoryIds' => [1, 3],
            'paymentTerms' => ['PIX ou transferência à vista em até 24 horas.', 'Retirada em até 15 dias, com agendamento pelo depositário.', 'Cobrança de armazenagem após o prazo de retirada, de R$ 120,00 por dia e por lote.'],
            'location' => 'Taubaté/SP',
            'coverSeed' => 'pregao-industrial',
        ],
    ];

    /** @var array<int,array<string,mixed>> */
    private const LOT_SEEDS = [
        [
            'id' => 1,
            'slug' => 'seda-toyota-corolla-altis-2021',
            'auctionId' => 1,
            'number' => 1,
            'title' => 'Sedã Toyota Corolla Altis 2.0 — 2021',
            'description' => 'Sedã de diretoria com 62.400 km rodados, câmbio CVT, bancos em couro e central multimídia original. Rodou apenas em trechos urbanos e de rodovia, com revisões feitas a cada 10 mil km na concessionária.',
            'report' => 'Laudo cautelar sem apontamento estrutural. Pintura original em seis das sete peças medidas; a porta traseira direita apresenta repintura por avaria de estacionamento. Pneus com 60% de vida útil e disco dianteiro dentro da medida mínima.',
            'categoryId' => 1,
            'seeds' => ['lote-corolla-a', 'lote-corolla-b', 'lote-corolla-c'],
            'startPrice' => 68000,
            'increment' => 1000,
            'reservePrice' => 78000,
            'closesAt' => ['@inMs', 120000],
            'status' => 'aberto',
            'views' => 2417,
            'watchers' => 138,
        ],
        [
            'id' => 2,
            'slug' => 'suv-jeep-compass-longitude-2022',
            'auctionId' => 1,
            'number' => 2,
            'title' => 'SUV Jeep Compass Longitude T270 — 2022',
            'description' => 'SUV turbo flex com 41.900 km, teto solar, faróis full LED e pacote de assistências de condução. Segundo dono, sempre em garagem coberta e com manual e duas chaves.',
            'report' => 'Vistoria cautelar aprovada. Sem indício de colisão relevante; para-choque dianteiro com micro-riscos de uso. Bateria trocada há quatro meses e alinhamento dentro da especificação de fábrica.',
            'categoryId' => 1,
            'seeds' => ['lote-compass-a', 'lote-compass-b'],
            'startPrice' => 92000,
            'increment' => 2000,
            'reservePrice' => null,
            'closesAt' => ['@inMs', 480000],
            'status' => 'aberto',
            'views' => 3182,
            'watchers' => 205,
        ],
        [
            'id' => 3,
            'slug' => 'pick-up-toyota-hilux-srx-4x4-2020',
            'auctionId' => 1,
            'number' => 3,
            'title' => 'Pick-up Toyota Hilux SRX 4x4 diesel — 2020',
            'description' => 'Cabine dupla automática com 88.300 km, tração 4x4 reduzida, capota marítima e protetor de caçamba. Usada por equipe de campo, sempre com carga leve e sem reboque.',
            'report' => 'Motor e câmbio sem vazamento aparente. Chassi íntegro e numeração legível. Suspensão traseira com folga leve nos jumelos, recomendada revisão preventiva. Ar-condicionado gelando adequadamente.',
            'categoryId' => 1,
            'seeds' => ['lote-hilux-a', 'lote-hilux-b', 'lote-hilux-c'],
            'startPrice' => 145000,
            'increment' => 2500,
            'reservePrice' => 160000,
            'closesAt' => ['@inMs', 2700000],
            'status' => 'aberto',
            'views' => 4126,
            'watchers' => 311,
        ],
        [
            'id' => 4,
            'slug' => 'van-renault-master-16-lugares-2019',
            'auctionId' => 1,
            'number' => 4,
            'title' => 'Van Renault Master 16 lugares — 2019',
            'description' => 'Van de transporte de equipe com 154.700 km, ar-condicionado traseiro, cintos de três pontos em todas as poltronas e cortinas laterais. Documentação de fretamento em dia.',
            'report' => 'Motor 2.3 dCi com compressão uniforme nos quatro cilindros. Embreagem substituída aos 141 mil km com nota fiscal anexa. Assoalho e longarinas sem corrosão perfurante; degrau de acesso com oxidação superficial.',
            'categoryId' => 1,
            'seeds' => ['lote-master-a', 'lote-master-b'],
            'startPrice' => 78000,
            'increment' => 1500,
            'reservePrice' => null,
            'closesAt' => ['@inMs', 10800000],
            'status' => 'aberto',
            'views' => 1608,
            'watchers' => 84,
        ],
        [
            'id' => 5,
            'slug' => 'hatch-volkswagen-polo-highline-2021',
            'auctionId' => 1,
            'number' => 5,
            'title' => 'Hatch Volkswagen Polo Highline 200 TSI — 2021',
            'description' => 'Compacto turbo com 47.100 km, câmbio automático de seis marchas, painel digital e sensor de estacionamento. Utilizado pela equipe comercial da região metropolitana.',
            'report' => 'Sem histórico de sinistro. Pintura original em todas as peças medidas. Pastilhas dianteiras trocadas na última revisão; correia acessória dentro do intervalo de troca.',
            'categoryId' => 1,
            'seeds' => ['lote-polo-a', 'lote-polo-b'],
            'startPrice' => 52000,
            'increment' => 1000,
            'reservePrice' => null,
            'closesAt' => ['@inMs', 32400000],
            'status' => 'aberto',
            'views' => 1974,
            'watchers' => 96,
        ],
        [
            'id' => 6,
            'slug' => 'motocicleta-honda-cb-500f-2022',
            'auctionId' => 1,
            'number' => 6,
            'title' => 'Motocicleta Honda CB 500F ABS — 2022',
            'description' => 'Naked média com 18.600 km, freios ABS nas duas rodas, escapamento original e protetores de motor. Usada no serviço de mensageria interna da companhia.',
            'report' => 'Corrente e coroa com desgaste dentro do limite. Pneus dianteiro e traseiro trocados há 4 mil km. Sem trincas em carenagem e sem marcas de queda no guidão ou nas manoplas.',
            'categoryId' => 1,
            'seeds' => ['lote-cb500-a'],
            'startPrice' => 24000,
            'increment' => 500,
            'reservePrice' => null,
            'closesAt' => ['@inMs', 97200000],
            'status' => 'aberto',
            'views' => 1220,
            'watchers' => 72,
        ],
        [
            'id' => 7,
            'slug' => 'seda-honda-civic-exl-2019',
            'auctionId' => 1,
            'number' => 7,
            'title' => 'Sedã Honda Civic EXL 2.0 — 2019',
            'description' => 'Sedã com 96.500 km, câmbio CVT, bancos em couro e sistema de som premium. Único proprietário, com histórico completo de revisões no sistema da montadora.',
            'report' => 'Cautelar aprovada com ressalva de repintura no para-lama dianteiro esquerdo. Suspensão sem ruído em teste de lombada. Ar-condicionado com carga recente e filtro de cabine novo.',
            'categoryId' => 1,
            'seeds' => ['lote-civic-a', 'lote-civic-b'],
            'startPrice' => 71000,
            'increment' => 1500,
            'reservePrice' => 82000,
            'closesAt' => ['@inMs', 111600000],
            'status' => 'aberto',
            'views' => 2065,
            'watchers' => 121,
        ],
        [
            'id' => 8,
            'slug' => 'caminhonete-fiat-toro-freedom-2021',
            'auctionId' => 1,
            'number' => 8,
            'title' => 'Caminhonete Fiat Toro Freedom 1.3 turbo — 2021',
            'description' => 'Picape intermediária com 58.200 km, câmbio automático de seis marchas, capota marítima e engate removível. Circulou entre o centro de distribuição e as lojas da rede.',
            'report' => 'Caçamba com riscos superficiais compatíveis com uso comercial. Sem corrosão no assoalho. Módulo do câmbio sem falha registrada na leitura do scanner. Documento sem restrição.',
            'categoryId' => 1,
            'seeds' => ['lote-toro-a', 'lote-toro-b'],
            'startPrice' => 88000,
            'increment' => 1500,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 2, 20],
            'status' => 'aberto',
            'views' => 1731,
            'watchers' => 88,
        ],
        [
            'id' => 9,
            'slug' => 'lote-12-notebooks-dell-latitude-5420',
            'auctionId' => 2,
            'number' => 1,
            'title' => 'Lote com 12 notebooks Dell Latitude 5420',
            'description' => 'Doze notebooks corporativos com processador Intel i5 de 11ª geração, 16 GB de memória e SSD de 256 GB. Acompanham as fontes originais e maletas de transporte.',
            'report' => 'Todas as unidades ligam e concluem o teste de memória. Duas apresentam desgaste de tecla e uma tem a dobradiça esquerda com folga. Baterias com saúde média de 78% segundo o utilitário do fabricante.',
            'categoryId' => 4,
            'seeds' => ['lote-notebooks-a', 'lote-notebooks-b'],
            'startPrice' => 14400,
            'increment' => 400,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 3, 19],
            'status' => 'aberto',
            'views' => 2890,
            'watchers' => 174,
        ],
        [
            'id' => 10,
            'slug' => 'servidor-rack-dell-poweredge-r740',
            'auctionId' => 2,
            'number' => 2,
            'title' => 'Servidor de rack Dell PowerEdge R740',
            'description' => 'Servidor 2U com dois processadores Xeon Silver, 128 GB de memória ECC, controladora RAID dedicada e fontes redundantes. Retirado do datacenter após migração para nuvem.',
            'report' => 'Ligado em bancada por duas horas sem alarme no iDRAC. Discos removidos conforme política de descarte. Um dos ventiladores traseiros apresenta ruído acima do normal e está indicado para troca.',
            'categoryId' => 4,
            'seeds' => ['lote-servidor-a', 'lote-servidor-b'],
            'startPrice' => 18500,
            'increment' => 500,
            'reservePrice' => 24000,
            'closesAt' => ['@dayAt', 3, 20],
            'status' => 'aberto',
            'views' => 2144,
            'watchers' => 148,
        ],
        [
            'id' => 11,
            'slug' => 'multifuncional-xerox-versalink-c7000',
            'auctionId' => 2,
            'number' => 3,
            'title' => 'Multifuncional Xerox VersaLink C7000',
            'description' => 'Impressora laser colorida A3 com duplex automático, alimentador de originais e dois cassetes de papel. Contador em 184 mil páginas, dentro da vida útil prevista.',
            'report' => 'Imprime página de teste sem falha de registro. Fusor com 62% de vida útil restante. Toner ciano em nível baixo. Painel sem trincas e rede funcionando por cabo e por Wi-Fi.',
            'categoryId' => 4,
            'seeds' => ['lote-impressora-a'],
            'startPrice' => 6200,
            'increment' => 200,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 4, 19],
            'status' => 'aberto',
            'views' => 942,
            'watchers' => 41,
        ],
        [
            'id' => 12,
            'slug' => 'lote-30-monitores-lg-24-ips',
            'auctionId' => 2,
            'number' => 4,
            'title' => 'Lote com 30 monitores LG 24" IPS',
            'description' => 'Trinta monitores de 23,8 polegadas, painel IPS Full HD, entrada HDMI e DisplayPort, com base ajustável em altura. Acompanham cabos de força e de vídeo.',
            'report' => 'Vinte e oito unidades sem defeito visível em teste de tela cheia. Duas apresentam pontos claros no canto inferior e foram separadas no laudo. Nenhuma tem trinca de painel.',
            'categoryId' => 4,
            'seeds' => ['lote-monitores-a', 'lote-monitores-b'],
            'startPrice' => 7500,
            'increment' => 250,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 4, 20],
            'status' => 'aberto',
            'views' => 1587,
            'watchers' => 93,
        ],
        [
            'id' => 13,
            'slug' => 'nobreak-trifasico-apc-smart-ups-10kva',
            'auctionId' => 2,
            'number' => 5,
            'title' => 'Nobreak trifásico APC Smart-UPS 10 kVA',
            'description' => 'Nobreak de dupla conversão para sala técnica, com bypass manual, placa de rede e display de eventos. Instalado em 2019 e desligado na desmobilização do datacenter.',
            'report' => 'Autonomia atual de 7 minutos em carga de 60%, contra 22 minutos de projeto — banco de baterias no fim da vida e orçado à parte. Eletrônica de potência sem falha registrada no histórico do painel.',
            'categoryId' => 3,
            'seeds' => ['lote-nobreak-a'],
            'startPrice' => 11800,
            'increment' => 300,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 5, 19],
            'status' => 'aberto',
            'views' => 1113,
            'watchers' => 57,
        ],
        [
            'id' => 14,
            'slug' => 'estacoes-de-trabalho-20-mesas',
            'auctionId' => 2,
            'number' => 6,
            'title' => 'Estações de trabalho — 20 mesas com divisória',
            'description' => 'Vinte estações em L com tampo de 25 mm, divisórias de vidro jateado, calha de cabeamento e gaveteiro de três gavetas com chave. Desmontagem já realizada e itens embalados por conjunto.',
            'report' => 'Tampos sem inchaço ou descolamento de borda. Três gaveteiros estão sem a chave original. Divisórias íntegras, com dois vidros apresentando lascas na quina inferior, sem risco de trinca.',
            'categoryId' => 3,
            'seeds' => ['lote-estacoes-a', 'lote-estacoes-b'],
            'startPrice' => 5400,
            'increment' => 200,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 5, 20],
            'status' => 'aberto',
            'views' => 806,
            'watchers' => 33,
        ],
        [
            'id' => 15,
            'slug' => 'switch-cisco-catalyst-9300-48-portas',
            'auctionId' => 2,
            'number' => 7,
            'title' => 'Switch Cisco Catalyst 9300 de 48 portas',
            'description' => 'Switch gerenciável de 48 portas Gigabit com PoE+, módulo de uplink de 10 Gbps e fonte redundante. Configuração de fábrica restaurada antes do inventário.',
            'report' => 'Boot completo sem erro de POST. Todas as portas respondem ao teste de link. Sem licença de software ativa e sem contrato de suporte vigente com o fabricante.',
            'categoryId' => 4,
            'seeds' => ['lote-switch-a'],
            'startPrice' => 9800,
            'increment' => 400,
            'reservePrice' => 13000,
            'closesAt' => ['@dayAt', 6, 19],
            'status' => 'aberto',
            'views' => 664,
            'watchers' => 28,
        ],
        [
            'id' => 16,
            'slug' => 'apartamento-78m2-vila-mariana',
            'auctionId' => 3,
            'number' => 1,
            'title' => 'Apartamento de 78 m² — Vila Mariana, São Paulo/SP',
            'description' => 'Apartamento de dois dormitórios com suíte, sala em dois ambientes, cozinha planejada e uma vaga coberta. Condomínio com portaria 24 horas, salão de festas e academia.',
            'report' => 'Imóvel desocupado, com pintura antiga e piso laminado em bom estado nos dormitórios. Infiltração antiga no forro do banheiro social já tratada. Matrícula sem ônus além da alienação em execução.',
            'categoryId' => 2,
            'seeds' => ['imovel-apartamento-a', 'imovel-apartamento-b'],
            'startPrice' => 480000,
            'increment' => 10000,
            'reservePrice' => 620000,
            'closesAt' => ['@dayAt', 12, 19],
            'status' => 'aberto',
            'views' => 5412,
            'watchers' => 402,
        ],
        [
            'id' => 17,
            'slug' => 'casa-terrea-140m2-campinas',
            'auctionId' => 3,
            'number' => 2,
            'title' => 'Casa térrea de 140 m² — Cidade Jardim, Campinas/SP',
            'description' => 'Casa em terreno de 300 m² com três dormitórios, edícula nos fundos e garagem para dois carros. Rua sem saída, arborizada, a 900 metros de escola e mercado.',
            'report' => 'Estrutura sem trinca aparente. Telhado com telhas cerâmicas em bom estado e calhas necessitando limpeza. Instalação elétrica com quadro antigo, indicada a modernização antes da ocupação.',
            'categoryId' => 2,
            'seeds' => ['imovel-casa-a', 'imovel-casa-b'],
            'startPrice' => 620000,
            'increment' => 15000,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 12, 19],
            'status' => 'aberto',
            'views' => 3878,
            'watchers' => 254,
        ],
        [
            'id' => 18,
            'slug' => 'terreno-1200m2-sorocaba',
            'auctionId' => 3,
            'number' => 3,
            'title' => 'Terreno de 1.200 m² — distrito industrial, Sorocaba/SP',
            'description' => 'Terreno plano com frente de 24 metros para via asfaltada, zoneamento industrial e infraestrutura completa de água, esgoto e energia trifásica na testada.',
            'report' => 'Área limpa e murada em três faces. Sondagem antiga indica solo com boa capacidade de suporte. Não há edificação averbada na matrícula nem restrição ambiental incidente sobre o lote.',
            'categoryId' => 2,
            'seeds' => ['imovel-terreno-a'],
            'startPrice' => 310000,
            'increment' => 10000,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 12, 20],
            'status' => 'aberto',
            'views' => 2260,
            'watchers' => 131,
        ],
        [
            'id' => 19,
            'slug' => 'sala-comercial-42m2-curitiba',
            'auctionId' => 3,
            'number' => 4,
            'title' => 'Sala comercial de 42 m² — Centro, Curitiba/PR',
            'description' => 'Sala em edifício comercial consolidado, com ar-condicionado central, banheiro privativo e uma vaga em garagem rotativa. Elevadores modernizados em 2023.',
            'report' => 'Piso vinílico com desgaste na área de circulação. Divisórias removidas pelo antigo locatário, deixando marcas no forro. Condomínio em dia e sem processo de rateio extraordinário em curso.',
            'categoryId' => 2,
            'seeds' => ['imovel-sala-a'],
            'startPrice' => 195000,
            'increment' => 5000,
            'reservePrice' => 240000,
            'closesAt' => ['@dayAt', 12, 20],
            'status' => 'aberto',
            'views' => 1490,
            'watchers' => 76,
        ],
        [
            'id' => 20,
            'slug' => 'galpao-logistico-900m2-jundiai',
            'auctionId' => 3,
            'number' => 5,
            'title' => 'Galpão logístico de 900 m² — Jundiaí/SP',
            'description' => 'Galpão com pé-direito de 9 metros, duas docas niveladoras, piso de alta resistência e escritório em mezanino. Acesso direto à rodovia Anhanguera pelo km 58.',
            'report' => 'Cobertura metálica com pintura desgastada e dois pontos de infiltração localizados na calha central. Piso sem trinca estrutural. Sistema de combate a incêndio com projeto aprovado e vistoria vencida.',
            'categoryId' => 2,
            'seeds' => ['imovel-galpao-a', 'imovel-galpao-b'],
            'startPrice' => 1250000,
            'increment' => 25000,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', 12, 20],
            'status' => 'aberto',
            'views' => 3104,
            'watchers' => 188,
        ],
        [
            'id' => 21,
            'slug' => 'serigrafia-assinada-bandeiras-1998',
            'auctionId' => 4,
            'number' => 1,
            'title' => 'Serigrafia assinada — "Bandeiras", 1998',
            'description' => 'Serigrafia sobre papel Arches, tiragem 27/100, assinada e datada a lápis pelo artista na margem inferior direita. Moldura de madeira natural com vidro antirreflexo.',
            'report' => 'Papel com leve amarelecimento nas bordas, sem foxing. Cores estáveis, sem esmaecimento perceptível sob luz natural. Moldura original com pequeno atrito na quina superior esquerda.',
            'categoryId' => 5,
            'seeds' => ['lote-serigrafia-a', 'lote-serigrafia-b'],
            'startPrice' => 8500,
            'increment' => 500,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', -30, 19],
            'status' => 'arrematado',
            'views' => 1832,
            'watchers' => 97,
        ],
        [
            'id' => 22,
            'slug' => 'oleo-sobre-tela-paisagem-litoranea-1972',
            'auctionId' => 4,
            'number' => 2,
            'title' => 'Óleo sobre tela — paisagem litorânea, 1972',
            'description' => 'Óleo sobre tela de 80 x 60 cm, assinado no canto inferior esquerdo, com etiqueta de galeria no chassi. Peça representativa do período litorâneo do artista.',
            'report' => 'Craquelê fino e estável em toda a superfície, compatível com a idade da obra. Verniz oxidado, com limpeza recomendada por restaurador. Chassi original sem ataque de insetos.',
            'categoryId' => 5,
            'seeds' => ['lote-oleo-a'],
            'startPrice' => 12000,
            'increment' => 1000,
            'reservePrice' => 26000,
            'closesAt' => ['@dayAt', -30, 19],
            'status' => 'sem-lance',
            'views' => 1204,
            'watchers' => 63,
        ],
        [
            'id' => 23,
            'slug' => 'relogio-omega-seamaster-automatico',
            'auctionId' => 4,
            'number' => 3,
            'title' => 'Relógio Omega Seamaster automático',
            'description' => 'Relógio masculino em aço, caixa de 41 mm, movimento automático, pulseira original e fecho dobrável. Acompanha caixa e certificado de revisão de 2023.',
            'report' => 'Cronometragem dentro da tolerância do fabricante em teste de 24 horas. Vidro de safira sem risco. Pulseira com folga leve nos elos centrais. Estanqueidade testada e aprovada a 5 atm.',
            'categoryId' => 6,
            'seeds' => ['lote-relogio-a', 'lote-relogio-b'],
            'startPrice' => 14500,
            'increment' => 500,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', -30, 20],
            'status' => 'arrematado',
            'views' => 2611,
            'watchers' => 176,
        ],
        [
            'id' => 24,
            'slug' => 'escultura-em-bronze-42cm',
            'auctionId' => 4,
            'number' => 4,
            'title' => 'Escultura em bronze — 42 cm, tiragem 3/8',
            'description' => 'Escultura em bronze com pátina escura sobre base de granito preto, numerada 3/8 e assinada na base. Peça de meia-figura, do período tardio do artista.',
            'report' => 'Pátina uniforme, sem oxidação ativa. Base de granito com lasca de 4 mm na aresta traseira. Fixação entre peça e base firme, sem folga. Sem solda aparente de reparo.',
            'categoryId' => 5,
            'seeds' => ['lote-escultura-a'],
            'startPrice' => 9800,
            'increment' => 400,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', -30, 20],
            'status' => 'retirado',
            'views' => 740,
            'watchers' => 22,
        ],
        [
            'id' => 25,
            'slug' => 'empilhadeira-a-gas-hyster-h50ft',
            'auctionId' => 5,
            'number' => 1,
            'title' => 'Empilhadeira a gás Hyster H50FT',
            'description' => 'Empilhadeira de 2,5 toneladas, torre triplex com elevação de 4,7 metros, deslocador lateral e cabine com proteção superior. Horímetro em 9.140 horas.',
            'report' => 'Motor partindo a frio sem fumaça excessiva. Mangueiras hidráulicas com sinal de ressecamento e troca recomendada. Garfos sem empeno, dentro da tolerância de desgaste da norma.',
            'categoryId' => 3,
            'seeds' => ['lote-empilhadeira-a', 'lote-empilhadeira-b'],
            'startPrice' => 42000,
            'increment' => 1000,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', -60, 17],
            'status' => 'arrematado',
            'views' => 1918,
            'watchers' => 104,
        ],
        [
            'id' => 26,
            'slug' => 'torno-mecanico-nardini-mascote-220',
            'auctionId' => 5,
            'number' => 2,
            'title' => 'Torno mecânico Nardini Mascote MS-220',
            'description' => 'Torno universal com barramento de 2.000 mm entre pontas, placa de três castanhas, luneta fixa e móvel, motor trifásico de 5 cv. Manual e jogo de ferramentas incluídos.',
            'report' => 'Barramento com desgaste leve no primeiro terço, dentro do aceitável para uso geral. Fuso sem folga axial perceptível. Painel elétrico original, com contatoras indicadas para substituição.',
            'categoryId' => 3,
            'seeds' => ['lote-torno-a', 'lote-torno-b'],
            'startPrice' => 28000,
            'increment' => 1000,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', -60, 17],
            'status' => 'arrematado',
            'views' => 1466,
            'watchers' => 88,
        ],
        [
            'id' => 27,
            'slug' => 'compressor-parafuso-atlas-copco-ga22',
            'auctionId' => 5,
            'number' => 3,
            'title' => 'Compressor de parafuso Atlas Copco GA22',
            'description' => 'Compressor rotativo de 22 kW com secador integrado, painel eletrônico e reservatório de 500 litros. Instalado em sala de utilidades com registro de manutenção preventiva.',
            'report' => 'Elemento compressor com 31 mil horas registradas. Secador funcionando com ponto de orvalho dentro do especificado. Vazamento leve na conexão de saída, com reparo simples indicado.',
            'categoryId' => 3,
            'seeds' => ['lote-compressor-a'],
            'startPrice' => 19500,
            'increment' => 500,
            'reservePrice' => 27000,
            'closesAt' => ['@dayAt', -60, 18],
            'status' => 'sem-lance',
            'views' => 1050,
            'watchers' => 46,
        ],
        [
            'id' => 28,
            'slug' => 'caminhao-mercedes-benz-accelo-1016-2016',
            'auctionId' => 5,
            'number' => 4,
            'title' => 'Caminhão Mercedes-Benz Accelo 1016 — 2016',
            'description' => 'Caminhão leve com baú de 6,20 metros, plataforma elevatória de 1.000 kg e 312 mil km rodados. Usado no transporte interno entre a fábrica e o centro de distribuição.',
            'report' => 'Motor sem vazamento de óleo aparente e sem fumaça azul em aceleração. Baú com assoalho íntegro e laterais amassadas na traseira. Plataforma elevatória operando nos dois sentidos.',
            'categoryId' => 1,
            'seeds' => ['lote-caminhao-a', 'lote-caminhao-b'],
            'startPrice' => 138000,
            'increment' => 2500,
            'reservePrice' => null,
            'closesAt' => ['@dayAt', -60, 18],
            'status' => 'arrematado',
            'views' => 2372,
            'watchers' => 143,
        ],
    ];

    /**
     * Quantos lances cada lote recebe e quem termina como último a dar lance.
     *
     * @var array<int,array<string,mixed>>
     */
    private const BID_PLAN = [
        1 => ['count' => 9],
        2 => ['count' => 8],
        3 => ['count' => 10, 'leader' => self::VISITOR_BIDDER_ID],
        4 => ['count' => 6, 'alsoVisitor' => true],
        5 => ['count' => 8],
        6 => ['count' => 5],
        7 => ['count' => 6],
        8 => ['count' => 7],
        9 => ['count' => 7],
        10 => ['count' => 9, 'leader' => self::VISITOR_BIDDER_ID],
        11 => ['count' => 5],
        12 => ['count' => 6],
        13 => ['count' => 7, 'alsoVisitor' => true],
        14 => ['count' => 4],
        15 => ['count' => 0],
        16 => ['count' => 0],
        17 => ['count' => 0],
        18 => ['count' => 0],
        19 => ['count' => 0],
        20 => ['count' => 0],
        21 => ['count' => 7, 'leader' => self::VISITOR_BIDDER_ID],
        // O lote 22 recebe poucos lances de propósito: é o caso de reserva não atingida.
        22 => ['count' => 3],
        23 => ['count' => 9],
        24 => ['count' => 0],
        25 => ['count' => 7],
        26 => ['count' => 6, 'leader' => self::VISITOR_BIDDER_ID],
        27 => ['count' => 4],
        28 => ['count' => 7],
    ];

    /**
     * Lotes em que outro participante deixou um teto acima do lance atual: quando
     * o visitante dá lance, o robô cobre pelo incremento mínimo.
     */
    private const AUTO_LOTS = [2, 3, 5, 9, 12];

    /** @var array<int,array<string,mixed>> */
    private const PAYMENTS = [
        ['payment' => 'pago', 'paidOffsetDays' => 2],
        ['payment' => 'pendente', 'paidOffsetDays' => null],
        ['payment' => 'pago', 'paidOffsetDays' => 1],
        ['payment' => 'atrasado', 'paidOffsetDays' => null],
        ['payment' => 'pago', 'paidOffsetDays' => 3],
    ];

    // =====================================================================
    // Hash, imagens e datas
    // =====================================================================

    /**
     * Mesmo hash do React (`h = (h * 31 + charCodeAt(i)) >>> 0`), lendo unidades
     * UTF-16 para bater com `String.prototype.charCodeAt`.
     */
    public static function seedHash(string $s): int
    {
        $u = mb_convert_encoding($s, 'UTF-16LE', 'UTF-8');
        $h = 0;
        $len = strlen($u);
        for ($i = 0; $i < $len; $i += 2) {
            $code = ord($u[$i]) | (ord($u[$i + 1]) << 8);
            $h = ($h * 31 + $code) % 4294967296;
        }

        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = mb_strtolower($seed);
        if (preg_match('/avatar|leiloeir|participante|people|person|profile|user/u', $s)) {
            return 'people';
        }
        if (preg_match('/apartamento|building|casa|cidade|city|galpao|imovel|predio|sala|terreno|urban/u', $s)) {
            return 'city';
        }

        return 'work';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** URL determinística por semente — fotos de lote, capas de pregão e avatares. */
    public static function image(string $seed, int $w = 960, int $h = 640): string
    {
        $ids = self::IMG[self::imgCategory($seed)];

        return self::unsplash($ids[self::seedHash('au-'.$seed) % count($ids)], $w, $h);
    }

    /** Avatar quadrado (conjunto `people`) — leiloeiros e participantes. */
    public static function avatar(string $seed): string
    {
        $ids = self::IMG['people'];

        return self::unsplash($ids[self::seedHash('au-av-'.$seed) % count($ids)], 120, 120);
    }

    /** Instante da requisição em milissegundos (o `BASE` do mock). */
    public static function nowMs(): int
    {
        return self::$now ??= (int) floor(microtime(true) * 1000);
    }

    /** ISO 8601 em UTC com milissegundos, igual ao `Date#toISOString()`. */
    private static function iso(int $ms): string
    {
        $seconds = intdiv($ms, 1000);
        $millis = $ms - $seconds * 1000;
        if ($millis < 0) {
            $seconds -= 1;
            $millis += 1000;
        }

        return gmdate('Y-m-d\TH:i:s', $seconds).'.'.str_pad((string) $millis, 3, '0', STR_PAD_LEFT).'Z';
    }

    private static function msFromIso(string $iso): int
    {
        $d = new \DateTimeImmutable($iso);

        return ((int) $d->format('U')) * 1000 + (int) $d->format('v');
    }

    /** Data no futuro/passado a partir de hoje, com hora cheia no fuso local. */
    private static function dayAt(int $offsetDays, int $hour = 15): string
    {
        $ms = self::nowMs() + $offsetDays * 86400000;
        $tz = new \DateTimeZone(date_default_timezone_get());
        $d = (new \DateTimeImmutable('@'.intdiv($ms, 1000)))->setTimezone($tz)->setTime($hour, 0, 0, 0);

        return self::iso(((int) $d->format('U')) * 1000);
    }

    /** Fecha daqui a `ms` — os lotes que encerram durante a demonstração. */
    private static function inMs(int $ms): string
    {
        return self::iso(self::nowMs() + $ms);
    }

    /** Resolve os marcadores das sementes (`@av`, `@dayAt`, `@inMs`). */
    private static function hydrate(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }
        if (isset($value[0]) && is_string($value[0]) && str_starts_with($value[0], '@')) {
            return match ($value[0]) {
                '@av' => self::avatar((string) $value[1]),
                '@dayAt' => self::dayAt((int) $value[1], (int) $value[2]),
                '@inMs' => self::inMs((int) $value[1]),
                default => $value,
            };
        }

        return array_map(static fn ($v) => self::hydrate($v), $value);
    }

    // =====================================================================
    // PRNG — o mesmo LCG do React
    // =====================================================================

    /**
     * `s = (s * 1664525 + 1013904223) >>> 0` — o produto cabe em 2^53, então o
     * float do JS e o inteiro de 64 bits do PHP dão exatamente o mesmo valor.
     *
     * @return \Closure(): float
     */
    private static function rng(int $seed): \Closure
    {
        $s = $seed % 4294967296;

        return static function () use (&$s): float {
            $s = ($s * 1664525 + 1013904223) % 4294967296;

            return $s / 4294967296;
        };
    }

    // =====================================================================
    // Catálogos
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    public static function categories(): array
    {
        return self::CATEGORY_SEEDS;
    }

    /** @return array<int,array<string,mixed>> */
    public static function auctioneers(): array
    {
        return self::$cache['auctioneers'] ??= array_map(
            static fn (array $a): array => self::hydrate($a),
            self::AUCTIONEER_SEEDS
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function bidders(): array
    {
        return self::$cache['bidders'] ??= array_map(
            static fn (array $b): array => self::hydrate($b),
            self::BIDDER_SEEDS
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function auctions(): array
    {
        return self::$cache['auctions'] ??= array_map(
            static fn (array $a): array => self::hydrate($a),
            self::AUCTION_SEEDS
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function lots(): array
    {
        return self::$cache['lots'] ??= array_map(
            static fn (array $l): array => self::hydrate($l),
            self::LOT_SEEDS
        );
    }

    // =====================================================================
    // Lances — sempre crescentes por lote, em múltiplos do incremento
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    public static function bids(): array
    {
        if (isset(self::$cache['bids'])) {
            return self::$cache['bids'];
        }

        $out = [];
        $base = self::nowMs();

        foreach (self::lots() as $lot) {
            $plan = self::BID_PLAN[$lot['id']] ?? null;
            if (! $plan || $plan['count'] === 0) {
                continue;
            }

            $auction = self::auctionById((int) $lot['auctionId']);
            $auctionId = (int) $auction['id'];
            $pool = array_values(array_filter(
                self::bidders(),
                static fn (array $b): bool => ! $b['blocked'] && in_array($auctionId, $b['auctionIds'], true)
            ));
            $rand = self::rng(self::seedHash('bids-'.$lot['slug']));

            $from = self::msFromIso((string) $auction['opensAt']);
            $closes = self::msFromIso((string) $lot['closesAt']);
            // Em lote aberto os lances param um pouco antes de agora; em lote
            // encerrado, um pouco antes do fechamento.
            $to = min($closes, $base) - 240000;
            $span = max(1800000, $to - $from);

            $amount = (int) $lot['startPrice'];
            $previous = -1;
            $count = (int) $plan['count'];

            for ($i = 0; $i < $count; $i++) {
                // O primeiro lance é o preço inicial; os demais sobem 1 a 3 incrementos.
                if ($i > 0) {
                    $amount += (int) $lot['increment'] * (1 + (int) floor($rand() * 3));
                }

                if ($i === $count - 1 && isset($plan['leader'])) {
                    $bidderId = (int) $plan['leader'];
                } elseif ($i === $count - 2 && ! empty($plan['alsoVisitor'])) {
                    $bidderId = self::VISITOR_BIDDER_ID;
                } else {
                    // O visitante só entra nas posições planejadas — nunca por sorteio.
                    $candidate = (int) $pool[(int) floor($rand() * count($pool))]['id'];
                    $guard = 0;
                    while (($candidate === $previous || $candidate === self::VISITOR_BIDDER_ID) && $guard < 16) {
                        $candidate = (int) $pool[(int) floor($rand() * count($pool))]['id'];
                        $guard++;
                    }
                    $bidderId = $candidate;
                }
                $previous = $bidderId;

                $at = $from + (int) round(($span * ($i + 1)) / ($count + 1)) + (int) round($rand() * 1500000);

                // Parte do histórico vem do robô de lance automático — todo lote
                // com quatro lances ou mais tem pelo menos um. A ordem das
                // chamadas do PRNG segue o curto-circuito do `&&`/`||` do JS.
                $auto = false;
                if ($i > 1) {
                    $auto = $i % 3 === 0 ? true : $rand() < 0.2;
                }

                $out[] = [
                    'id' => 0,
                    'lotId' => (int) $lot['id'],
                    'bidderId' => $bidderId,
                    'amount' => $amount,
                    'at' => self::iso(min($at, $to)),
                    'auto' => $auto,
                    'canceled' => false,
                ];
            }
        }

        // `sort` estável nos dois lados (ES2019 e PHP 8), então a ordem bate.
        usort($out, static fn (array $a, array $b): int => strcmp((string) $a['at'], (string) $b['at']));
        foreach ($out as $i => $bid) {
            $out[$i]['id'] = $i + 1;
        }

        return self::$cache['bids'] = $out;
    }

    // =====================================================================
    // Tetos de lance automático
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    public static function autoBids(): array
    {
        if (isset(self::$cache['autoBids'])) {
            return self::$cache['autoBids'];
        }

        $out = [];
        $bids = self::bids();

        foreach (self::AUTO_LOTS as $lotId) {
            $lot = self::lotById($lotId);
            if (! $lot) {
                continue;
            }
            $auction = self::auctionById((int) $lot['auctionId']);
            $top = self::topBid($bids, $lotId);
            $base = $top ? (int) $top['amount'] : (int) $lot['startPrice'];
            $auctionId = (int) $auction['id'];
            $topBidderId = $top ? (int) $top['bidderId'] : null;

            // Nunca o líder atual e nunca o visitante: o teto é de um concorrente.
            $pool = array_values(array_filter(
                self::bidders(),
                static fn (array $b): bool => ! $b['blocked']
                    && (int) $b['id'] !== self::VISITOR_BIDDER_ID
                    && (int) $b['id'] !== $topBidderId
                    && in_array($auctionId, $b['auctionIds'], true)
                    && ($b['limit'] === null || $b['limit'] > $base * 1.3)
            ));
            if (! $pool) {
                continue;
            }
            $bidder = $pool[self::seedHash('auto-'.$lot['slug']) % count($pool)];

            $out[] = [
                'id' => count($out) + 1,
                'lotId' => $lotId,
                'bidderId' => (int) $bidder['id'],
                'maxAmount' => $base + (int) $lot['increment'] * (3 + (self::seedHash((string) $lot['slug']) % 4)),
                'createdAt' => self::iso(self::nowMs() - 360000),
            ];
        }

        return self::$cache['autoBids'] = $out;
    }

    // =====================================================================
    // Arremates
    // =====================================================================

    /** @return array<int,array<string,mixed>> */
    public static function awards(): array
    {
        if (isset(self::$cache['awards'])) {
            return self::$cache['awards'];
        }

        $out = [];
        $bids = self::bids();
        $i = 0;

        foreach (self::lots() as $lot) {
            if ($lot['status'] !== 'arrematado') {
                continue;
            }
            $auction = self::auctionById((int) $lot['auctionId']);
            $top = self::topBid($bids, (int) $lot['id']);
            if (! $top) {
                continue;
            }

            $plan = self::PAYMENTS[$i % count(self::PAYMENTS)];
            $i++;

            $commission = round((int) $top['amount'] * (float) $auction['commissionPercent']) / 100;

            $out[] = [
                'lotId' => (int) $lot['id'],
                'bidderId' => (int) $top['bidderId'],
                'amount' => (int) $top['amount'],
                'at' => (string) $lot['closesAt'],
                'commission' => $commission == (int) $commission ? (int) $commission : $commission,
                'payment' => $plan['payment'],
                'paidAt' => $plan['paidOffsetDays'] === null
                    ? null
                    : self::iso(self::msFromIso((string) $lot['closesAt']) + ((int) $plan['paidOffsetDays']) * 86400000),
            ];
        }

        return self::$cache['awards'] = $out;
    }

    /** Maior lance não cancelado do lote — a origem de todo preço exibido. */
    private static function topBid(array $bids, int $lotId): ?array
    {
        $valid = array_values(array_filter(
            $bids,
            static fn (array $b): bool => (int) $b['lotId'] === $lotId && ! $b['canceled']
        ));
        if (! $valid) {
            return null;
        }
        usort($valid, static function (array $a, array $b): int {
            return $b['amount'] <=> $a['amount'] ?: strcmp((string) $b['at'], (string) $a['at']);
        });

        return $valid[0];
    }

    // =====================================================================
    // Buscas usadas pelos controllers (título da aba e 404)
    // =====================================================================

    /** @return array<string,mixed>|null */
    public static function auctionBySlug(string $slug): ?array
    {
        foreach (self::auctions() as $auction) {
            if ($auction['slug'] === $slug) {
                return $auction;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function auctionById(int $id): ?array
    {
        foreach (self::auctions() as $auction) {
            if ((int) $auction['id'] === $id) {
                return $auction;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function lotBySlug(string $slug): ?array
    {
        foreach (self::lots() as $lot) {
            if ($lot['slug'] === $slug) {
                return $lot;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function lotById(int $id): ?array
    {
        foreach (self::lots() as $lot) {
            if ((int) $lot['id'] === $id) {
                return $lot;
            }
        }

        return null;
    }

    /** @return array<string,mixed>|null */
    public static function categoryBySlug(string $slug): ?array
    {
        foreach (self::CATEGORY_SEEDS as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }
}
