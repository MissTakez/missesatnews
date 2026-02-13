/* 
 * TRIBE EVENTS JS FIX - Aplicado SOMENTE na página /events
 * Script para forçar fundo branco e texto preto nos eventos
 */

function nukeEventsBorder() {
    // VERIFICAÇÃO: Só roda se estiver na view de eventos
    if (!document.querySelector('.tribe-events-view') && !document.querySelector('.tribe-events-pg-template')) {
        return;
    }

    // 1. Containers Largos -> Transparente
    const containers = document.querySelectorAll(
        '#tribe-events-content, #tribe-events-pg-template, .tribe-events-pg-template, .tribe-events-content-wrapper, .tribe-common-l-container, .tribe-events-view'
    );
    containers.forEach(el => {
         el.style.setProperty('background', 'transparent', 'important');
         el.style.setProperty('background-color', 'transparent', 'important');
         el.style.setProperty('border', 'none', 'important');
    });

    // 2. Linhas de Eventos -> BRANCO (Obrigatório)
    const eventRows = document.querySelectorAll('.tribe-events-calendar-list__event-row, .tribe-events-calendar-list__event-row--featured, article.tribe-events-calendar-list__event');
    eventRows.forEach(row => {
         row.style.setProperty('background-color', '#ffffff', 'important');
         row.style.setProperty('background', '#ffffff', 'important');
         row.style.setProperty('color', '#000000', 'important');
         
         // 3. TUDO dentro da linha -> Cor Preta
         const allChildren = row.querySelectorAll('*');
         allChildren.forEach(child => {
             // PROTEÇÃO 1: Não tocar em admin bar ou footer
             if (child.closest('#wpadminbar')) return;
             if (child.closest('.site-footer')) return;
             
             // PROTEÇÃO 2: Não tocar em Instagram widgets
             if (child.className && typeof child.className === 'string' && child.className.includes('instagram')) return;
             if (child.getAttribute('href') && child.getAttribute('href').includes('instagram')) return;

             const style = window.getComputedStyle(child);
             
             // PROTEÇÃO 3: Se o fundo for ROXO, manter texto BRANCO
             if (style.backgroundColor === '#7B1FA2' || style.backgroundColor === 'rgb(123, 31, 162)') {
                  child.style.setProperty('color', '#ffffff', 'important');
                  return;
             }

             child.style.setProperty('color', '#000000', 'important');
             // Se o filho tiver bg preto, mata ele
             if (style.backgroundColor === 'rgb(0, 0, 0)' || style.backgroundColor === '#000000') {
                 child.style.setProperty('background-color', 'transparent', 'important');
             }
         });
    });

    // 4. Se houver um bloco preto teimoso (Date Tag Daynum)
    const dateTags = document.querySelectorAll('.tribe-events-calendar-list__event-date-tag-daynum');
    dateTags.forEach(dt => {
        dt.style.setProperty('color', '#000000', 'important');
        dt.style.setProperty('background', 'transparent', 'important');
    });
}

// Tenta remover em vários momentos
document.addEventListener('DOMContentLoaded', nukeEventsBorder);
window.addEventListener('load', nukeEventsBorder);
setInterval(nukeEventsBorder, 1000); // Polling agressivo por 5s
setTimeout(() => { for(var i = 0; i<99999; i++) clearInterval(i); }, 5000); // Para o polling
