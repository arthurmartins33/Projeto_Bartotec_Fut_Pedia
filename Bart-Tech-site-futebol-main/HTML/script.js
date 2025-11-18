// ---------------- CONFIGURAÇÕES ----------------
const API_KEY = '1fabf1f777c1cefb6ff9aca24bd14ec6';
const PROXY = 'https://api.allorigins.win/raw?url='; // PROXY REATIVADO

// 🔥 FILTROS AMPLIADOS e FLEXÍVEIS (cada termo é opcional)
const KEYWORDS_LIST = [
    'soccer', 'player',
   
   
    
    
];

// A API entende vírgulas como OU (OR), então vamos unir:
const KEYWORDS = KEYWORDS_LIST.join(',');

// Mais idiomas — amplia cobertura internacional:
const LANGUAGES = 'en,pt,es,fr,it,de';

const articlesContainer = document.getElementById('articles');
const carouselContainer = document.getElementById('carousel');
const isHomePage = document.body.classList.contains('home-page');
const newsLimitApi = isHomePage ? 11 : 20;
const newsLimitGrid = isHomePage ? 6 : 20;

// Chave do localStorage
const NEWS_STORAGE_KEY = 'currentArticleDetail';


// ---------------- CLIQUE NA NOTÍCIA ----------------
function handleArticleClick(articleData) {
    localStorage.setItem(NEWS_STORAGE_KEY, JSON.stringify(articleData));
    window.location.href = 'detalhe.html';
}


// ---------------- CARREGAR NOTÍCIAS ----------------
async function loadNews() {
    if (document.body.classList.contains('detail-page')) return; 
    if (!articlesContainer && !carouselContainer) return;

    if (articlesContainer) {
        articlesContainer.innerHTML = '<p>Tentando carregar notícias de futebol...</p>';
    }

    try {
        // 🔗 Montagem da URL com codificação correta
        const baseUrl = `https://api.mediastack.com/v1/news?access_key=${API_KEY}&categories=sports&languages=${LANGUAGES}&limit=${newsLimitApi}&keywords=${encodeURIComponent(KEYWORDS)}`;
        
        // Passagem pelo proxy
        const res = await fetch(PROXY + encodeURIComponent(baseUrl));
        const data = await res.json();

        if (!res.ok) {
            console.error(`Erro na resposta do Proxy: ${res.status} - ${res.statusText}`, data);
            if (articlesContainer) articlesContainer.innerHTML = `<p>Erro ${res.status}: Não foi possível carregar as notícias. (O proxy pode estar fora do ar).</p>`;
            return;
        }

        if (data.data && data.data.length > 0) { 
            if (articlesContainer) articlesContainer.innerHTML = '';
            let articleCount = 0;
            
            // CARROSSEL
            if (isHomePage && carouselContainer) {
                const carouselTrack = document.createElement('div');
                carouselTrack.classList.add('carousel-track');
                
                const carouselArticles = data.data.filter(a => a.title && a.image).slice(0, 5);

                carouselArticles.forEach(article => {
                    const item = document.createElement('div');
                    item.classList.add('carousel-item');
                    
                    const link = document.createElement('a');
                    link.href = 'javascript:void(0)'; 
                    link.onclick = (e) => {
                        e.preventDefault();
                        handleArticleClick(article);
                    };
                    link.innerHTML = `
                        <img src="${article.image}" alt="${article.title}">
                        <h3>${article.title}</h3>`;
                    
                    item.appendChild(link);
                    carouselTrack.appendChild(item);
                });
                
                if (carouselTrack.children.length > 0) {
                    carouselContainer.innerHTML = '';
                    carouselContainer.appendChild(carouselTrack);
                    initCarousel();
                } else {
                    carouselContainer.style.display = 'none';
                }
            }

            // GRID DE ARTIGOS
            data.data.forEach(article => {
                if (articleCount < newsLimitGrid && articlesContainer && article.title && article.source && article.description) {
                    const card = document.createElement('div');
                    card.classList.add('card');
                    
                    const linkContent = document.createElement('a');
                    linkContent.href = 'javascript:void(0)';
                    linkContent.onclick = (e) => {
                        e.preventDefault();
                        handleArticleClick(article);
                    };

                    linkContent.innerHTML = `
                        ${article.image ? `<img src="${article.image}" alt="${article.title}">` : ''}
                        <div class="card-content">
                            <h3>${article.title}</h3>
                            <p>${article.source} • ${new Date(article.published_at).toLocaleDateString('pt-BR')}</p>
                        </div>`;
                            
                    card.appendChild(linkContent);
                    articlesContainer.appendChild(card);
                    articleCount++;
                }
            });
            
            if (articlesContainer && articleCount === 0) {
                articlesContainer.innerHTML = '<p>A busca retornou resultados, mas nenhum atendeu aos critérios de exibição (imagem, título, descrição). Tente simplificar os filtros.</p>';
            }

        } else {
            if (articlesContainer) articlesContainer.innerHTML = '<p>ERRO DE LIMITE/DADOS: A API não retornou notícias. Verifique se o limite foi atingido ou o filtro ainda está restrito.</p>';
        }
    } catch (err) {
        console.error("Erro ao carregar notícias:", err);
        if (articlesContainer)
            articlesContainer.innerHTML = '<p>Erro de conexão ao carregar notícias. Verifique se sua extensão de CORS está ativa.</p>';
    }
}


// ---------------- CARROSSEL ----------------
function initCarousel() {
    const prevBtn = document.getElementById('prev');
    const nextBtn = document.getElementById('next');
    const track = document.querySelector('#carousel .carousel-track'); 
    let index = 0;

    if (!track) return;
    
    const items = track.querySelectorAll('.carousel-item'); 
    if (items.length === 0) return;
    
    const totalItems = items.length;
    track.style.width = `${totalItems * 100}%`; 

    items.forEach(item => {
        item.style.width = `${100 / totalItems}%`;
    });
    
    function showSlide(i) {
        index = (i + totalItems) % totalItems;
        track.style.transform = `translateX(-${index * (100 / totalItems)}%)`; 
    }
    
    showSlide(0);
    prevBtn?.addEventListener('click', () => showSlide(index - 1));
    nextBtn?.addEventListener('click', () => showSlide(index + 1));
    
    setInterval(() => {
        showSlide(index + 1);
    }, 5000); 
}


// ---------------- ATUALIZA ANO AUTOMATICAMENTE ----------------
const yearEl = document.getElementById('year');
if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
}


// ---------------- DETALHES ----------------
function loadDetailPage() {
    if (!document.body.classList.contains('detail-page')) return;

    const articleDataString = localStorage.getItem(NEWS_STORAGE_KEY);
    const detailContainer = document.getElementById('article-detail');
    
    if (!detailContainer) return;

    if (!articleDataString) {
        detailContainer.innerHTML = '<h1>Notícia não encontrada</h1><p>Parece que você acessou a página diretamente ou o conteúdo expirou.</p>';
        return;
    }

    try {
        const article = JSON.parse(articleDataString);
        document.title = `FutPedia — ${article.title}`;
        
        const contentSnippet = article.content 
            ? `<p>${article.content.replace(/\.\.\. \[\+\d+ chars\]/, '')}</p>` 
            : '';
        
        const descriptionText = article.description ? `<p><strong>${article.description}</strong></p>` : '';
        const fallbackText = (!contentSnippet && !descriptionText) 
            ? '<p>Nenhuma prévia do conteúdo foi fornecida pela API.</p>' 
            : '';

        detailContainer.innerHTML = `
            <h1 class="section-title">${article.title}</h1>
            <p class="article-meta">
                Fonte: <strong>${article.source}</strong> • 
                Publicado em: ${new Date(article.published_at).toLocaleDateString('pt-BR')
                                     .replace(/\//g, '/')}
            </p>
            ${article.image ? `<img src="${article.image}" alt="${article.title}" class="article-image">` : ''}
            
            <div class="article-description">
                ${descriptionText}
                ${contentSnippet}
                ${fallbackText}
                
                <a href="${article.url}" target="_blank" class="cta-full-article">Leia o artigo completo na fonte &rarr;</a>
            </div>
        `;
        
    } catch(e) {
        detailContainer.innerHTML = '<h1>Erro ao carregar detalhes</h1>';
        console.error("Erro ao analisar dados da notícia:", e);
    }
}


// ---------------- EXECUÇÃO ----------------
if (document.body.classList.contains('detail-page')) {
    loadDetailPage();
} else {
    loadNews();
}
