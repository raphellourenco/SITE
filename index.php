<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/blog-posts.php';
require_once __DIR__ . '/data/blog-loader.php';
require_once __DIR__ . '/data/gallery-loader.php';

$page_title = 'Ótica Oriente — ' . SITE_SLOGAN . ' | ' . ANOS_EXPERIENCIA . ' anos de experiência em SJC';
$page_desc  = 'Há ' . ANOS_EXPERIENCIA . ' anos cuidando da sua saúde visual no Jardim Oriente, SJC. Óculos de grau, sol, lentes de contato, bolsas e acessórios. Atendimento personalizado com optometrista.';

require_once __DIR__ . '/includes/header.php';

// Posts recentes para o preview do blog
$postsRecentes = getBlogPosts(3);
$totalPosts    = countPosts();
$proximoPost   = getNextPostDate();
?>

<!-- ══ PROMO STRIP ══════════════════════════════════════════════════════════ -->
<div class="promo-strip" role="complementary" aria-label="Destaques">
    <div class="promo-strip__inner">
        <span class="promo-strip__item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <?= ANOS_EXPERIENCIA ?>+ anos de experiência — desde <?= ANO_EXPERIENCIA ?>
        </span>
        <span class="promo-strip__item">✦</span>
        <span class="promo-strip__item">Bolsas a partir de R$ 30 · Parcelamos em 10x sem juros</span>
        <span class="promo-strip__item">✦</span>
        <span class="promo-strip__item">Siga <strong><?= SOCIAL_STATS['instagram_user'] ?></strong> no Instagram!</span>
        <span class="promo-strip__item">✦</span>
        <span class="promo-strip__item">
            <?php if (isOpenNow()): ?>
            <span class="status-aberto">
                <span style="display:inline-block;width:8px;height:8px;background:#4ade80;border-radius:50%;animation:pulse 2s infinite;"></span>
                Aberto agora
            </span>
            <?php else: ?>
            <span class="status-fechado">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Seg–Sex 09–18h30 · Sáb 09–13h
            </span>
            <?php endif; ?>
        </span>
    </div>
</div>

<!-- ══ HERO ═════════════════════════════════════════════════════════════════ -->
<section class="hero" id="inicio" aria-label="Ótica Oriente">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="hero__overlay" aria-hidden="true"></div>
    <div class="container">
        <div class="hero__content">

            <div class="hero__eyebrow">
                <span class="about__badge-dot"></span>
                Jardim Oriente · SJC · <?= ANOS_LOJA ?> anos de loja
            </div>

            <h1 class="hero__title">
                Ótica Oriente —<br>
                <em><?= SITE_SLOGAN ?></em>
            </h1>

            <p class="hero__desc">
                <strong><?= ANOS_EXPERIENCIA ?>+ anos de experiência</strong> no ramo ótico.
                Aqui você não encontra apenas um vendedor — recebe uma consultoria
                completa para a sua saúde visual, com as melhores marcas do mercado.
            </p>

            <div class="hero__actions">
                <a href="<?= SOCIAL['whatsapp_link'] ?>" class="btn btn--whatsapp btn--lg"
                   target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Fale pelo WhatsApp
                </a>
                <a href="<?= SOCIAL['instagram'] ?>" target="_blank" rel="noopener"
                   class="btn btn--outline btn--lg"
                   style="background:linear-gradient(135deg,rgba(131,58,180,.3),rgba(253,29,29,.25));border-color:rgba(255,255,255,.5);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    Seguir no Instagram
                </a>
            </div>

            <div class="hero__trust">
                <div class="trust-item trust-item--highlight">
                    <div class="trust-item__number" data-counter="<?= ANOS_EXPERIENCIA ?>" data-suffix="+">0</div>
                    <div class="trust-item__label">Anos de<br>experiência</div>
                </div>
                <div class="trust-item">
                    <div class="trust-item__number" data-counter="<?= ANOS_LOJA ?>" data-suffix="+">0</div>
                    <div class="trust-item__label">Anos<br>de loja</div>
                </div>
                <div class="trust-item">
                    <div class="trust-item__number" data-counter="1252" data-suffix="">0</div>
                    <div class="trust-item__label">Fãs no<br>Facebook</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ MARCAS — Lentes & Armações ══════════════════════════════════════════ -->
<div class="brands-section-wrap">

    <!-- ── LENTES ──────────────────────────────────────────────────────── -->
    <div class="brands-block">
        <div class="container">
            <div class="brands-block__header">
                <span class="brands-block__tag">Lentes</span>
                <h3 class="brands-block__title">Marcas de Lentes</h3>
                <p class="brands-block__sub">As melhores tecnologias para sua saúde visual</p>
            </div>
        </div>
        <div class="brands-carousel-wrap" aria-label="Marcas de lentes" role="region">
            <div class="brands-track">
                <!-- Conjunto 1 -->
                <div class="brand-logo-card" title="Varilux"><img src="assets/images/MARCAS LENTES/varilux.png" alt="Varilux" loading="lazy"></div>
                <div class="brand-logo-card" title="Zeiss"><img src="assets/images/MARCAS LENTES/zeiss.png" alt="Zeiss" loading="lazy"></div>
                <div class="brand-logo-card" title="Hoya"><img src="assets/images/MARCAS LENTES/hoya.png" alt="Hoya" loading="lazy"></div>
                <div class="brand-logo-card" title="Kodak"><img src="assets/images/MARCAS LENTES/lentes kodak.png" alt="Kodak Lenses" loading="lazy"></div>
                <div class="brand-logo-card" title="Braslab"><img src="assets/images/MARCAS LENTES/braslab.png" alt="Braslab" loading="lazy"></div>
                <div class="brand-logo-card" title="Optivil"><img src="assets/images/MARCAS LENTES/optivil.png" alt="Optivil" loading="lazy"></div>
                <div class="brand-logo-card" title="Visco"><img src="assets/images/MARCAS LENTES/visco.png" alt="Visco" loading="lazy"></div>
                <div class="brand-logo-card" title="HB Lentes"><img src="assets/images/MARCAS LENTES/hb.png" alt="HB" loading="lazy"></div>
                <!-- Duplicata para loop infinito -->
                <div class="brand-logo-card" title="Varilux"><img src="assets/images/MARCAS LENTES/varilux.png" alt="Varilux" loading="lazy"></div>
                <div class="brand-logo-card" title="Zeiss"><img src="assets/images/MARCAS LENTES/zeiss.png" alt="Zeiss" loading="lazy"></div>
                <div class="brand-logo-card" title="Hoya"><img src="assets/images/MARCAS LENTES/hoya.png" alt="Hoya" loading="lazy"></div>
                <div class="brand-logo-card" title="Kodak"><img src="assets/images/MARCAS LENTES/lentes kodak.png" alt="Kodak Lenses" loading="lazy"></div>
                <div class="brand-logo-card" title="Braslab"><img src="assets/images/MARCAS LENTES/braslab.png" alt="Braslab" loading="lazy"></div>
                <div class="brand-logo-card" title="Optivil"><img src="assets/images/MARCAS LENTES/optivil.png" alt="Optivil" loading="lazy"></div>
                <div class="brand-logo-card" title="Visco"><img src="assets/images/MARCAS LENTES/visco.png" alt="Visco" loading="lazy"></div>
                <div class="brand-logo-card" title="HB Lentes"><img src="assets/images/MARCAS LENTES/hb.png" alt="HB" loading="lazy"></div>
            </div>
        </div>
    </div>

    <!-- ── ARMAÇÕES ────────────────────────────────────────────────────── -->
    <div class="brands-block brands-block--alt">
        <div class="container">
            <div class="brands-block__header">
                <span class="brands-block__tag">Armações</span>
                <h3 class="brands-block__title">Marcas de Armações</h3>
                <p class="brands-block__sub">Estilo e qualidade para todos os gostos</p>
            </div>
        </div>
        <div class="brands-carousel-wrap brands-carousel-wrap--rtl" aria-label="Marcas de armações" role="region">
            <div class="brands-track brands-track--rtl">
                <!-- Conjunto 1 -->
                <div class="brand-logo-card" title="HB Surf"><img src="assets/images/MARCAS ARMACAO/hb.png" alt="HB Surf" loading="lazy"></div>
                <div class="brand-logo-card" title="Detroit Eyewear"><img src="assets/images/MARCAS ARMACAO/detroit.png" alt="Detroit Eyewear" loading="lazy"></div>
                <div class="brand-logo-card" title="Fox Eyewear"><img src="assets/images/MARCAS ARMACAO/fox.png" alt="Fox Eyewear" loading="lazy"></div>
                <div class="brand-logo-card" title="JP"><img src="assets/images/MARCAS ARMACAO/jp.png" alt="JP" loading="lazy"></div>
                <div class="brand-logo-card" title="Lavorato"><img src="assets/images/MARCAS ARMACAO/lavorato.png" alt="Lavorato" loading="lazy"></div>
                <div class="brand-logo-card" title="Carmen Vitti"><img src="assets/images/MARCAS ARMACAO/carmen vitti.png" alt="Carmen Vitti" loading="lazy"></div>
                <div class="brand-logo-card" title="Signus"><img src="assets/images/MARCAS ARMACAO/signus.png" alt="Signus" loading="lazy"></div>
                <div class="brand-logo-card" title="Reebok"><img src="assets/images/MARCAS ARMACAO/rebook.png" alt="Reebok" loading="lazy"></div>
                <div class="brand-logo-card" title="Smart"><img src="assets/images/MARCAS ARMACAO/smart.png" alt="Smart" loading="lazy"></div>
                <div class="brand-logo-card" title="Vertz"><img src="assets/images/MARCAS ARMACAO/vertz.png" alt="Vertz" loading="lazy"></div>
                <!-- Duplicata para loop infinito -->
                <div class="brand-logo-card" title="HB Surf"><img src="assets/images/MARCAS ARMACAO/hb.png" alt="HB Surf" loading="lazy"></div>
                <div class="brand-logo-card" title="Detroit Eyewear"><img src="assets/images/MARCAS ARMACAO/detroit.png" alt="Detroit Eyewear" loading="lazy"></div>
                <div class="brand-logo-card" title="Fox Eyewear"><img src="assets/images/MARCAS ARMACAO/fox.png" alt="Fox Eyewear" loading="lazy"></div>
                <div class="brand-logo-card" title="JP"><img src="assets/images/MARCAS ARMACAO/jp.png" alt="JP" loading="lazy"></div>
                <div class="brand-logo-card" title="Lavorato"><img src="assets/images/MARCAS ARMACAO/lavorato.png" alt="Lavorato" loading="lazy"></div>
                <div class="brand-logo-card" title="Carmen Vitti"><img src="assets/images/MARCAS ARMACAO/carmen vitti.png" alt="Carmen Vitti" loading="lazy"></div>
                <div class="brand-logo-card" title="Signus"><img src="assets/images/MARCAS ARMACAO/signus.png" alt="Signus" loading="lazy"></div>
                <div class="brand-logo-card" title="Reebok"><img src="assets/images/MARCAS ARMACAO/rebook.png" alt="Reebok" loading="lazy"></div>
                <div class="brand-logo-card" title="Smart"><img src="assets/images/MARCAS ARMACAO/smart.png" alt="Smart" loading="lazy"></div>
                <div class="brand-logo-card" title="Vertz"><img src="assets/images/MARCAS ARMACAO/vertz.png" alt="Vertz" loading="lazy"></div>
            </div>
        </div>
    </div>

</div>

<!-- ══ ANOS DE EXPERIÊNCIA (seção dedicada, automática) ════════════════════ -->
<section class="years-section" id="experiencia" aria-labelledby="anos-title">
    <div class="container">
        <div class="years-inner">

            <!-- Badge grande com número automático -->
            <div class="reveal">
                <div class="exp-badge" role="img" aria-label="<?= ANOS_EXPERIENCIA ?> anos de experiência no ramo ótico">
                    <div class="exp-badge__number">
                        <span data-counter="<?= ANOS_EXPERIENCIA ?>" data-suffix="">0</span><sup>+</sup>
                    </div>
                    <div class="exp-badge__text">
                        <strong>anos de<br>experiência</strong>
                        <span>no ramo ótico</span>
                        <span class="exp-badge__since">Desde <?= ANO_EXPERIENCIA ?> · <?= ANOS_LOJA ?> anos de loja</span>
                    </div>
                </div>
            </div>

            <!-- Stats automáticas -->
            <div>
                <header style="margin-bottom:var(--space-10);" class="reveal">
                    <span class="eyebrow">Nossa Trajetória</span>
                    <h2 id="anos-title" class="display-md" style="color:#fff;margin-top:var(--space-3);">
                        Uma história contada<br>em décadas de visão
                    </h2>
                    <div class="divider-gold" style="margin:var(--space-4) 0;"></div>
                    <p style="color:rgba(255,255,255,.7);line-height:1.75;">
                        O Laércio começou no setor ótico em <strong style="color:var(--c-gold);"><?= ANO_EXPERIENCIA ?></strong>.
                        Em <strong style="color:var(--c-gold);"><?= ANO_FUNDACAO ?></strong>, abriu a Ótica Oriente
                        no Jardim Oriente. Cada ano, mais famílias confiando na nossa equipe.
                    </p>
                </header>

                <div class="years-stats">
                    <div class="years-stat reveal reveal-delay-1">
                        <div class="years-stat__num" data-counter="<?= ANOS_EXPERIENCIA ?>" data-suffix="+">0</div>
                        <div class="years-stat__label">Anos de<br>experiência</div>
                        <div class="years-stat__sub">Desde <?= ANO_EXPERIENCIA ?></div>
                    </div>
                    <div class="years-stat reveal reveal-delay-2">
                        <div class="years-stat__num" data-counter="<?= ANOS_LOJA ?>" data-suffix="+">0</div>
                        <div class="years-stat__label">Anos de<br>loja própria</div>
                        <div class="years-stat__sub">Fundada em <?= ANO_FUNDACAO ?></div>
                    </div>
                    <div class="years-stat reveal reveal-delay-3">
                        <div class="years-stat__num" data-counter="1252" data-suffix="">0</div>
                        <div class="years-stat__label">Fãs no<br>Facebook</div>
                        <div class="years-stat__sub">e crescendo!</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ══ SOBRE ═════════════════════════════════════════════════════════════════ -->
<section class="section section--cream" id="sobre">
    <div class="container">
        <div class="about-grid">
            <div class="about__img-mosaic reveal">
                <div class="mosaic-img mosaic-img--tall">
                    <picture>
                        <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-sol-feminino.webp" type="image/webp">
                        <img src="http://localhost:8080/ORIENTE/assets/images/loja-sol-feminino.jpg"
                             alt="Vitrine de óculos de sol feminino — Detroit e Delboli na Ótica Oriente SJC"
                             width="600" height="900" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="mosaic-img">
                    <picture>
                        <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-infantil.webp" type="image/webp">
                        <img src="http://localhost:8080/ORIENTE/assets/images/loja-infantil.jpg"
                             alt="Linha infantil Primus Kids e TKO — óculos coloridos para crianças"
                             width="400" height="300" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="mosaic-img">
                    <picture>
                        <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-sol-masculino.webp" type="image/webp">
                        <img src="http://localhost:8080/ORIENTE/assets/images/loja-sol-masculino.jpg"
                             alt="Fox Eyewear e HB — vitrine masculina na Ótica Oriente SJC"
                             width="400" height="300" loading="lazy" decoding="async">
                    </picture>
                </div>
            </div>

            <div class="about__text">
                <div class="about__badge reveal">
                    <span class="about__badge-dot"></span>
                    Jardim Oriente · SJC desde <?= ANO_FUNDACAO ?>
                </div>
                <h2 class="display-md reveal reveal-delay-1">
                    Uma ótica de bairro<br>com alma de consultório
                </h2>
                <div class="divider-gold reveal reveal-delay-1" style="margin:var(--space-4) 0;"></div>
                <p class="lead reveal reveal-delay-2">
                    Em <?= ANO_FUNDACAO ?>, Laércio trouxe para o Jardim Oriente uma visão única:
                    uma ótica onde cada cliente recebe <strong>consultoria real</strong> sobre sua
                    saúde visual — não apenas um vendedor de óculos.
                </p>
                <p class="reveal reveal-delay-3"
                   style="color:var(--c-text-muted);margin-top:var(--space-4);line-height:1.75;">
                    Com <strong><?= ANOS_EXPERIENCIA ?>+ anos de experiência</strong> no setor e
                    <strong><?= ANOS_LOJA ?>+ anos de loja</strong> no Jardim Oriente, somos referência
                    em São José dos Campos. Hoje somos seguidos por <strong><?= SOCIAL_STATS['facebook_likes'] ?> pessoas
                    no Facebook</strong> e pelo Instagram <a href="<?= SOCIAL['instagram'] ?>"
                    target="_blank" rel="noopener" style="color:var(--c-gold);font-weight:700;"><?= SOCIAL_STATS['instagram_user'] ?></a>.
                </p>
                <p class="reveal reveal-delay-3"
                   style="color:var(--c-text-muted);margin-top:var(--space-3);line-height:1.75;">
                    Além de óculos de grau, sol e lentes de contato, temos uma curadoria especial
                    de <strong>bolsas e acessórios</strong> — porque beleza e saúde visual caminham juntas.
                </p>
                <div class="about__values reveal reveal-delay-4">
                    <div class="value-item">
                        <div class="value-item__label">Missão</div>
                        <div class="value-item__text">Cuidar da saúde visual com atendimento personalizado e produtos de qualidade.</div>
                    </div>
                    <div class="value-item">
                        <div class="value-item__label">Experiência</div>
                        <div class="value-item__text"><?= ANOS_EXPERIENCIA ?>+ anos no setor ótico. <?= ANOS_LOJA ?>+ anos de loja no Jardim Oriente.</div>
                    </div>
                    <div class="value-item">
                        <div class="value-item__label">Redes sociais</div>
                        <div class="value-item__text"><?= SOCIAL_STATS['instagram_user'] ?> no Instagram · <?= SOCIAL_STATS['facebook_likes'] ?> curtidas no Facebook</div>
                    </div>
                    <div class="value-item">
                        <div class="value-item__label">Garantia</div>
                        <div class="value-item__text">Adaptação garantida. Se não serviu, encontramos a solução.</div>
                    </div>
                </div>
                <div class="reveal reveal-delay-5" style="margin-top:var(--space-8);display:flex;gap:var(--space-3);flex-wrap:wrap;">
                    <a href="<?= SOCIAL['whatsapp_link'] ?>" class="btn btn--navy" target="_blank" rel="noopener">Agende sua visita</a>
                    <a href="<?= SOCIAL['instagram'] ?>" class="btn btn--outline" target="_blank" rel="noopener"
                       style="color:var(--c-navy);border-color:var(--c-navy);">Seguir no Instagram</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ PRODUTOS ══════════════════════════════════════════════════════════════ -->
<section class="section" id="produtos">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Nossos Produtos</span>
            <h2 class="display-md">Tudo que você precisa<br>para enxergar com estilo</h2>
            <div class="divider-gold"></div>
            <p class="lead" style="margin-top:var(--space-4);">Óculos femininos, masculinos e infantis · Bolsas e acessórios · Atendimento especializado</p>
        </header>
        <div class="products-grid">
            <?php
            $products = [
                ['loja-sol-feminino.jpg','Variedade de óculos de sol — Detroit, Femme Basil e Delboli na Ótica Oriente',
                 'Feminino · Masculino · Infantil','Óculos de Sol','oculos-sol',
                 'Femininos, masculinos e infantis das marcas Detroit, Femme Basil, Koala Bay e mais. Proteção UV400 garantida.',
                 'Detroit · Femme Basil · Koala Bay · Delboli'],
                ['loja-sol-masculino.jpg','Fox Eyewear e HB em vitrine decorada com tema Brasil na Ótica Oriente',
                 'Grau','Óculos de Grau','oculos-grau',
                 'Armações HB, Fox Eyewear, Ana Hickmann e outras marcas premium. Consultor óptico para indicar o melhor para você.',
                 'Fox Eyewear · HB · Ana Hickmann · Bulget'],
                ['loja-infantil.jpg','Coleção infantil Primus Kids e TKO — óculos coloridos para crianças',
                 'Infantil','Linha Infantil','infantil',
                 'Primus Kids, TKO e marcas especializadas para crianças. Armações leves, coloridas e com garantia de adaptação.',
                 'Primus Kids · TKO · Coleção Infantil'],
                ['loja-bolsas.jpg','Bolsas femininas e carteiras em promoção — variedade de modelos e cores',
                 'Exclusivo · Promoção','Bolsas & Acessórios','bolsas',
                 'Curadoria especial de bolsas femininas, carteiras e porta-documentos. Promoções a partir de R$ 30,00.',
                 'Promoções especiais · A partir de R$ 30,00'],
            ];
            foreach ($products as [$img,$alt,$tag,$title,$id,$desc,$marcas]):
                $webp = str_replace(['.jpg','.jpeg','.png'], '.webp', $img); ?>
            <article class="product-card reveal" id="<?= $id ?>">
                <div class="product-card__img-wrap">
                    <picture>
                        <source srcset="/assets/images/<?= $webp ?>" type="image/webp">
                        <img class="product-card__img" src="http://localhost:8080/ORIENTE/assets/images/<?= $img ?>"
                             alt="<?= htmlspecialchars($alt) ?>" width="560" height="420"
                             loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="product-card__body">
                    <span class="product-card__tag"><?= $tag ?></span>
                    <h3 class="product-card__title"><?= $title ?></h3>
                    <p class="product-card__desc"><?= $desc ?></p>
                    <p style="font-size:var(--fs-xs);color:var(--c-gold);font-weight:600;margin-bottom:var(--space-4);"><?= $marcas ?></p>
                    <a href="<?= SOCIAL['whatsapp'] ?>?text=Olá!%20Gostaria%20de%20saber%20mais%20sobre%20<?= rawurlencode($title) ?>."
                       class="product-card__action" target="_blank" rel="noopener">
                        Pedir orçamento
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ PROMOÇÕES ═════════════════════════════════════════════════════════════ -->
<section class="section section--cream" id="promocoes">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Promoções em andamento</span>
            <h2 class="display-md">Ofertas reais<br>da nossa loja</h2>
            <div class="divider-gold"></div>
        </header>
        <div class="promo-grid">
            <?php
            $promos = [
                ['<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
                 'Bolsas Selecionadas','R$ 65',true,'Visto na vitrine'],
                ['<path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/>',
                 'Bolsas Compactas','R$ 35',false,'Visto na vitrine'],
                ['<rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>',
                 'Carteiras','R$ 30',false,'Visto na vitrine'],
                ['<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
                 'Porta-documentos','R$ 65',true,'Marca Couro Faces'],
            ];
            foreach ($promos as [$icon,$label,$price,$dest,$hint]): ?>
            <div class="promo-card <?= $dest?'promo-card--destaque':'' ?> reveal">
                <?php if ($dest): ?><span class="promo-card__badge">Promoção</span><?php endif; ?>
                <div class="promo-card__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $icon ?></svg>
                </div>
                <div class="promo-card__label"><?= htmlspecialchars($label) ?></div>
                <div class="promo-card__price"><?= $price ?></div>
                <p style="font-size:var(--fs-xs);color:<?= $dest?'rgba(255,255,255,.5)':'var(--c-text-muted)' ?>;margin-bottom:var(--space-4);"><?= $hint ?></p>
                <a href="<?= SOCIAL['whatsapp'] ?>?text=Olá!%20Vi%20a%20promoção%20de%20<?= rawurlencode($label) ?>%20e%20tenho%20interesse!"
                   class="promo-card__cta" target="_blank" rel="noopener">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Quero esta oferta
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ VITRINE DINÂMICA — fotos do painel admin ══════════════════════════════ -->
<?php
$galleryPhotos  = getAlbumPhotos('gallery', 8);
$promoPhotos    = getAlbumPhotos('promotions', 4);
$hasGallery     = !empty($galleryPhotos);
$hasPromos      = !empty($promoPhotos);

// Fallback com fotos originais se nenhuma foto foi enviada ainda
if (!$hasGallery): ?>
<!-- Galeria aparece aqui quando você enviar fotos pelo painel admin (/admin/) -->
<?php else: ?>
<section class="section section--cream" id="galeria" aria-labelledby="galeria-title">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Nossa Vitrine</span>
            <h2 id="galeria-title" class="display-md">Fotos reais<br>da nossa loja</h2>
            <div class="divider-gold"></div>
            <p class="lead" style="margin-top:var(--space-4);">
                Atualizadas diretamente pelo painel — sempre as fotos mais recentes da Ótica Oriente.
            </p>
        </header>

        <div class="gallery-grid">
            <?php foreach ($galleryPhotos as $photo): ?>
            <div class="gallery-item reveal" role="button" tabindex="0"
                 aria-label="Ver <?= htmlspecialchars($photo['alt']) ?>">
                <img src="<?= htmlspecialchars($photo['url']) ?>"
                     alt="<?= htmlspecialchars($photo['alt']) ?>"
                     loading="lazy">
                <?php if (!empty($photo['caption'])): ?>
                <div class="gallery-item__overlay">
                    <span class="gallery-item__label"><?= htmlspecialchars($photo['caption']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($hasPromos): ?>
        <div style="margin-top:var(--space-10);">
            <h3 class="display-sm" style="text-align:center;margin-bottom:var(--space-6);">📸 Promoções em Destaque</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:var(--space-4);">
                <?php foreach ($promoPhotos as $photo): ?>
                <div class="product-card reveal">
                    <div class="product-card__img-wrap">
                        <img class="product-card__img" src="<?= htmlspecialchars($photo['url']) ?>"
                             alt="<?= htmlspecialchars($photo['alt']) ?>" loading="lazy">
                    </div>
                    <?php if (!empty($photo['caption'])): ?>
                    <div class="product-card__body">
                        <p class="product-card__desc" style="margin-bottom:var(--space-3);"><?= htmlspecialchars($photo['caption']) ?></p>
                        <a href="<?= SOCIAL['whatsapp_link'] ?>" class="product-card__action" target="_blank" rel="noopener">
                            Saber mais <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ══ GALERIA REAL DA LOJA ═══════════════════════════════════════════════ -->
<section class="section" id="galeria-loja" aria-labelledby="galeria-loja-title">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Nossa loja em fotos</span>
            <h2 id="galeria-loja-title" class="display-md">Veja nossa vitrine<br>de perto</h2>
            <div class="divider-gold"></div>
            <p>Fotos reais da loja — venha nos visitar no Jardim Oriente, SJC.</p>
        </header>

        <div class="galeria-real-grid reveal">

            <div class="galeria-real-item" data-label="Bolsas &amp; Acessórios">
                <picture>
                    <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-bolsas.webp" type="image/webp">
                    <img src="http://localhost:8080/ORIENTE/assets/images/loja-bolsas.jpg"
                         alt="Vitrine de bolsas femininas e carteiras em promoção — Ótica Oriente SJC"
                         loading="lazy" decoding="async">
                </picture>
                <div class="galeria-real-item__label">
                    <span>Bolsas &amp; Acessórios</span>
                    <small>A partir de R$ 30</small>
                </div>
            </div>

            <div class="galeria-real-item" data-label="Linha Infantil">
                <picture>
                    <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-infantil.webp" type="image/webp">
                    <img src="http://localhost:8080/ORIENTE/assets/images/loja-infantil.jpg"
                         alt="Óculos infantis Primus Kids e TKO — vitrine colorida na Ótica Oriente"
                         loading="lazy" decoding="async">
                </picture>
                <div class="galeria-real-item__label">
                    <span>Linha Infantil</span>
                    <small>Primus Kids · TKO</small>
                </div>
            </div>

            <div class="galeria-real-item" data-label="Óculos de Sol Feminino">
                <picture>
                    <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-sol-feminino.webp" type="image/webp">
                    <img src="http://localhost:8080/ORIENTE/assets/images/loja-sol-feminino.jpg"
                         alt="Óculos de sol feminino Detroit, Delboli e Femme Basil — Ótica Oriente SJC"
                         loading="lazy" decoding="async">
                </picture>
                <div class="galeria-real-item__label">
                    <span>Óculos de Sol Feminino</span>
                    <small>Detroit · Delboli · Femme Basil</small>
                </div>
            </div>

            <div class="galeria-real-item" data-label="Óculos de Sol Masculino">
                <picture>
                    <source srcset="http://localhost:8080/ORIENTE/assets/images/loja-sol-masculino.webp" type="image/webp">
                    <img src="http://localhost:8080/ORIENTE/assets/images/loja-sol-masculino.jpg"
                         alt="Óculos de sol masculino Fox Eyewear e HB — vitrine temática Brasil"
                         loading="lazy" decoding="async">
                </picture>
                <div class="galeria-real-item__label">
                    <span>Óculos de Sol Masculino</span>
                    <small>Fox Eyewear · HB</small>
                </div>
            </div>

        </div>

        <div style="text-align:center;margin-top:2.5rem;" class="reveal">
            <a href="{= SOCIAL['whatsapp_link'] =}"
               class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Quero saber mais — WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- ══ REDES SOCIAIS ════════════════════════════════════════════════════════ -->
<section class="section" id="social" aria-labelledby="social-title">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Siga nas redes sociais</span>
            <h2 id="social-title" class="display-md">Acompanhe a<br>Ótica Oriente</h2>
            <div class="divider-gold"></div>
            <p>Novidades, promoções e dicas de saúde visual toda semana.</p>
        </header>

        <div class="social-cards-grid reveal">
            <!-- Instagram -->
            <a href="<?= SOCIAL['instagram'] ?>" target="_blank" rel="noopener"
               class="social-card social-card--ig">
                <div class="social-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </div>
                <div class="social-card__info">
                    <span class="social-card__handle"><?= SOCIAL_STATS['instagram_user'] ?></span>
                    <span class="social-card__desc">Posts semanais · Novidades e promoções</span>
                </div>
                <span class="social-card__action">Seguir →</span>
            </a>

            <!-- Facebook -->
            <a href="<?= SOCIAL['facebook'] ?>" target="_blank" rel="noopener"
               class="social-card social-card--fb">
                <div class="social-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </div>
                <div class="social-card__info">
                    <span class="social-card__handle">oticaoriente</span>
                    <span class="social-card__desc"><?= SOCIAL_STATS['facebook_likes'] ?> curtidas · Curta nossa página</span>
                </div>
                <span class="social-card__action">Curtir →</span>
            </a>

            <!-- WhatsApp -->
            <a href="<?= SOCIAL['whatsapp_link'] ?>" target="_blank" rel="noopener"
               class="social-card social-card--wa">
                <div class="social-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </div>
                <div class="social-card__info">
                    <span class="social-card__handle">WhatsApp</span>
                    <span class="social-card__desc">(12) 3933-4911 · Atendimento rápido</span>
                </div>
                <span class="social-card__action">Chamar →</span>
            </a>
        </div>
    </div>
</section>

<!-- ══ DIFERENCIAIS ══════════════════════════════════════════════════════════ -->
<section class="section section--navy" id="diferenciais">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Por que a Ótica Oriente</span>
            <h2 class="display-md" style="color:#fff;">O que nos torna diferentes</h2>
            <div class="divider-gold"></div>
        </header>
        <div class="diff-grid">
            <?php
            $diffs = [
                ['<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
                 'Atendimento Personalizado','Como se você chegasse a um consultório. Cada cliente recebe orientação completa sobre sua saúde visual.'],
                ['<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
                 'Optometrista na Loja','Contamos com optometrista — diferencial raro em óticas de bairro. Tiramos dúvidas técnicas gratuitamente.'],
                ['<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                 'Garantia de Adaptação','Não adaptou? Resolvemos. Nossa garantia é compromisso, não promessa de marketing.'],
                ['<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
                 'Limpeza & Ajustes Grátis','Manutenção completa gratuita para qualquer cliente — sem burocracia.'],
                ['<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                 'Parceria Oftalmológica','Trabalhamos com clínicas especializadas para encaminhar casos que precisam de avaliação médica.'],
                ['<rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>',
                 'Condições Especiais','Crediário próprio, parcelamento em 10x e desconto à vista. Saúde visual para todos.'],
            ];
            foreach ($diffs as $i => [$icon,$title,$desc]): ?>
            <div class="diff-card reveal reveal-delay-<?= min($i+1,5) ?>">
                <div class="diff-card__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><?= $icon ?></svg>
                </div>
                <h3 class="diff-card__title"><?= htmlspecialchars($title) ?></h3>
                <p class="diff-card__desc"><?= htmlspecialchars($desc) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ DEPOIMENTOS ══════════════════════════════════════════════════════════ -->
<section class="section section--dark" id="depoimentos">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">O que dizem nossos clientes</span>
            <h2 class="display-md" style="color:#fff;">Avaliações reais</h2>
            <div class="divider-gold"></div>
        </header>
        <div class="testimonials-grid">
            <?php
            $testimonials = [
                ['M','Maria C.','Seguidora no Instagram','O atendimento é diferente de qualquer outra ótica. Me explicaram tudo sobre meu grau e saí com óculos perfeitos. Sigo o @otica_oriente para ver as novidades!'],
                ['J','João S.','Fã no Facebook','Fui fazer ajuste e saí com óculos de sol novo! Preço justo, atendimento excelente. 1.252 curtidas no Facebook não são à toa.'],
                ['A','Ana P.','Mãe de cliente','Levei minha filha de 4 anos e fiquei impressionada. Paciência, técnica e carinho. A linha infantil deles é incrível!'],
                ['R','Roberto L.','Cliente há 7 anos','Ajuste e limpeza sempre gratuitos. São '.ANOS_LOJA.'+ anos de loja e essa tradição de qualidade nunca mudou.'],
                ['C','Carla M.','Nova cliente','Fui por indicação e adorei. Me ajudaram a escolher o modelo certo para meu rosto. Segui no Instagram na mesma hora!'],
                ['F','Fernando T.','Cliente recorrente','Qualidade nas marcas — Fox Eyewear, HB — e atendimento que supera as expectativas. Indico para todos.'],
            ];
            foreach ($testimonials as [$init,$name,$role,$text]): ?>
            <article class="testimonial-card reveal">
                <div class="testimonial-stars" aria-label="5 estrelas">
                    <?php for($s=0;$s<5;$s++): ?><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><?php endfor; ?>
                </div>
                <p class="testimonial-text">"<?= htmlspecialchars($text) ?>"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar" aria-hidden="true"><?= $init ?></div>
                    <div>
                        <div class="testimonial-name"><?= htmlspecialchars($name) ?></div>
                        <div class="testimonial-role"><?= htmlspecialchars($role) ?></div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ BLOG — posts automáticos semanais ════════════════════════════════════ -->
<section class="section section--cream" id="blog">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Blog de Saúde Visual · <?= $totalPosts ?> artigos publicados</span>
            <h2 class="display-md">Publicamos toda semana<br>para você se informar</h2>
            <div class="divider-gold"></div>
            <p class="lead" style="margin-top:var(--space-4);">
                Conteúdo automático semanal sobre saúde ocular, novidades e dicas.
                <?php if ($proximoPost): ?>
                Próximo post em <strong><?= date('d/m/Y', strtotime($proximoPost)) ?></strong>.
                <?php endif; ?>
            </p>
        </header>

        <div class="blog-grid">
            <?php foreach ($postsRecentes as $post): ?>
            <article class="blog-card reveal"
                     itemscope itemtype="https://schema.org/BlogPosting">
                <div class="blog-card__body">
                    <span class="blog-card__cat"
                          style="background:<?= $post['cat_color'] ?>22;color:<?= $post['cat_color'] ?>;border-color:<?= $post['cat_color'] ?>44;"
                          itemprop="articleSection"><?= htmlspecialchars($post['cat']) ?></span>
                    <h3 class="blog-card__title" itemprop="headline">
                        <?= htmlspecialchars($post['title']) ?>
                    </h3>
                    <p class="blog-card__excerpt" itemprop="description">
                        <?= htmlspecialchars($post['excerpt']) ?>
                    </p>
                    <div class="blog-card__meta">
                        <time itemprop="datePublished" datetime="<?= $post['publish_date'] ?>">
                            <?= date('d/m/Y', strtotime($post['publish_date'])) ?>
                        </time>
                        <span class="blog-card__meta-dot"></span>
                        <span><?= $post['read_time'] ?> min</span>
                        <span class="blog-card__meta-dot"></span>
                        <span><?= htmlspecialchars($post['author']) ?></span>
                    </div>
                    <div style="margin-top:var(--space-4);">
                        <a href="/pages/blog.php?slug=<?= urlencode($post['slug']) ?>"
                           class="product-card__action">
                            Ler artigo
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:var(--space-10);" class="reveal">
            <a href="/pages/blog.php" class="btn btn--navy">
                Ver todos os <?= $totalPosts ?> artigos
            </a>
        </div>
    </div>
</section>

<!-- ══ CTA ═══════════════════════════════════════════════════════════════════ -->
<div class="cta-banner">
    <div class="container">
        <h2 class="reveal">Pronto para ver o mundo<br>com mais clareza?</h2>
        <p class="reveal reveal-delay-1">Agende sua consulta gratuita com o optometrista — são <?= ANOS_EXPERIENCIA ?>+ anos de experiência a seu serviço.</p>
        <div class="actions reveal reveal-delay-2">
            <a href="<?= SOCIAL['whatsapp'] ?>?text=Olá!%20Gostaria%20de%20agendar%20uma%20consulta%20gratuita."
               class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Agendar consulta gratuita
            </a>
            <a href="tel:+551239334911" class="btn btn--outline btn--lg">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2.69h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 10.3a16 16 0 0 0 5.8 5.8l1.87-1.87a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <?= SITE_PHONE ?>
            </a>
        </div>
    </div>
</div>

<!-- ══ CONTATO ══════════════════════════════════════════════════════════════ -->
<section class="section" id="contato">
    <div class="container">
        <header class="section__header reveal">
            <span class="eyebrow">Fale Conosco</span>
            <h2 class="display-md">Presencialmente ou online —<br>estamos aqui</h2>
            <div class="divider-gold"></div>
        </header>
        <div class="contact-grid">
            <div class="contact-form reveal">
                <h3 style="font-family:var(--f-display);font-size:var(--fs-2xl);color:var(--c-navy);margin-bottom:var(--space-6);">Envie uma mensagem</h3>
                <form id="contactForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nome">Nome completo *</label>
                            <input type="text" id="nome" name="nome" required autocomplete="name" placeholder="Seu nome">
                        </div>
                        <div class="form-group">
                            <label for="telefone">WhatsApp *</label>
                            <input type="tel" id="telefone" name="telefone" required autocomplete="tel" placeholder="(12) 9xxxx-xxxx">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" autocomplete="email" placeholder="seu@email.com">
                    </div>
                    <div class="form-group">
                        <label for="assunto">Assunto</label>
                        <select id="assunto" name="assunto">
                            <option value="">Selecione</option>
                            <option>Óculos de Grau</option><option>Óculos de Sol</option>
                            <option>Lentes de Contato</option><option>Bolsas & Acessórios</option>
                            <option>Promoções</option><option>Consulta com Optometrista</option>
                            <option>Ajuste / Conserto</option><option>Outro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="mensagem">Mensagem *</label>
                        <textarea id="mensagem" name="mensagem" required placeholder="Como podemos ajudar?"></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--lg" style="width:100%;justify-content:center;">Enviar Mensagem</button>
                    <div id="formFeedback" class="form-feedback" role="alert" aria-live="polite"></div>
                </form>
            </div>

            <div class="contact-info reveal reveal-delay-2">
                <h3>Informações de Contato</h3>
                <?php
                $infos = [
                    ['<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
                     'Endereço', 'Av. Tókio, 513 — Jd. Oriente<br>São José dos Campos — SP', null],
                    ['<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2.69h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10.3a16 16 0 0 0 5.8 5.8l1.87-1.87a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
                     'Telefone', '<a href="tel:+551239334911">'.SITE_PHONE.'</a>', null],
                ];
                foreach ($infos as [$icon,$label,$val,$extra]): ?>
                <div class="info-item">
                    <div class="info-item__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $icon ?></svg>
                    </div>
                    <div>
                        <div class="info-item__label"><?= $label ?></div>
                        <div class="info-item__value"><?= $val ?></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Redes sociais no contato -->
                <div class="info-item">
                    <div class="info-item__icon" style="background:linear-gradient(135deg,#833ab4,#fd1d1d);" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </div>
                    <div>
                        <div class="info-item__label">Instagram</div>
                        <div class="info-item__value">
                            <a href="<?= SOCIAL['instagram'] ?>" target="_blank" rel="noopener"
                               style="color:var(--c-navy);font-weight:700;"><?= SOCIAL_STATS['instagram_user'] ?></a>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item__icon" style="background:#1877f2;" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </div>
                    <div>
                        <div class="info-item__label">Facebook</div>
                        <div class="info-item__value">
                            <a href="<?= SOCIAL['facebook'] ?>" target="_blank" rel="noopener"
                               style="color:var(--c-navy);font-weight:700;">
                               oticaoriente · <?= SOCIAL_STATS['facebook_likes'] ?> curtidas
                            </a>
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-item__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <div class="info-item__label">Horário
                            <?php if (isOpenNow()): ?>
                            <span style="color:#16a34a;font-weight:700;margin-left:8px;">● Aberto agora</span>
                            <?php endif; ?>
                        </div>
                        <div class="info-item__value">
                            <div class="hours-table">
                                <?php foreach (HORARIO as $dia => $h): ?>
                                <div class="hours-row">
                                    <span><?= $dia ?></span>
                                    <span class="<?= $h['display']==='Fechado'?'closed':'open' ?>"><?= $h['display'] ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mapa lazy: carrega apenas quando o usuário clicar — economiza ~500KB do Google Maps na carga inicial -->
                <div class="map-embed" id="mapWrap" style="position:relative;cursor:pointer;border-radius:var(--radius-xl);overflow:hidden;" onclick="loadMap()" role="button" aria-label="Clique para abrir o mapa da Ótica Oriente">
                    <!-- Placeholder visual até o clique -->
                    <div id="mapPlaceholder" style="height:260px;background:linear-gradient(135deg,#e2e8f0,#cbd5e0);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.75rem;transition:background .2s;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0A1F44" stroke-width="1.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <div style="text-align:center;">
                            <strong style="color:#0A1F44;font-size:.9rem;display:block;">Av. Tókio, 513 — Jd. Oriente</strong>
                            <span style="color:#718096;font-size:.8rem;">Clique para abrir o mapa</span>
                        </div>
                        <a href="https://maps.google.com/?q=Av.+T%C3%B3kio,+513,+Jardim+Oriente,+S%C3%A3o+Jos%C3%A9+dos+Campos,+SP"
                           target="_blank" rel="noopener noreferrer"
                           onclick="event.stopPropagation()"
                           style="background:#0A1F44;color:white;padding:.45rem 1rem;border-radius:9999px;font-size:.8rem;font-weight:600;text-decoration:none;">
                            Abrir no Google Maps ↗
                        </a>
                    </div>
                </div>
                <script>
                function loadMap() {
                    var w = document.getElementById('mapWrap');
                    var p = document.getElementById('mapPlaceholder');
                    if (p) p.style.display = 'none';
                    var f = document.createElement('iframe');
                    f.src = 'https://maps.google.com/maps?q=Av+T%C3%B3kio+513+Jardim+Oriente+S%C3%A3o+Jos%C3%A9+dos+Campos+SP&t=&z=16&ie=UTF8&iwloc=&output=embed';
                    f.width = '100%'; f.height = '260'; f.style.border = '0';
                    f.allowFullscreen = true; f.loading = 'lazy';
                    f.referrerPolicy = 'no-referrer-when-downgrade';
                    f.title = 'Ótica Oriente — Av. Tókio, 513, SJC';
                    w.style.cursor = 'default';
                    w.onclick = null;
                    w.appendChild(f);
                }
                // Auto-carregar mapa quando entrar na viewport (IntersectionObserver)
                if ('IntersectionObserver' in window) {
                    var mapObs = new IntersectionObserver(function(entries) {
                        if (entries[0].isIntersecting) { loadMap(); mapObs.disconnect(); }
                    }, { threshold: 0.5 });
                    mapObs.observe(document.getElementById('mapWrap'));
                }
                </script>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
