/**
 * @file
 * Galería dinámica con carousel
 */

(function(Drupal) {
  'use strict';

  Drupal.behaviors.galleryModalDynamic = {
    attach: function(context, settings) {
      if (typeof bootstrap === 'undefined') {
        console.warn('Bootstrap JS no está cargado');
        return;
      }
      
      // Construir el modal dinámicamente si no existe
      if (!document.getElementById('galleryModal')) {
        this.createModal();
      }
      
      this.attachThumbnailEvents(context);
    },
    
    createModal: function() {
      var modalHTML = `
        <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-fullscreen modal-dialog-centered">
            <div class="modal-content bg-dark">
              <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body d-flex align-items-center justify-content-center p-0">
                <div id="galleryCarousel" class="carousel slide w-100 h-100" data-bs-ride="false">
                  <div class="carousel-inner d-flex align-items-center" style="min-height: 90vh;"></div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;
      
      document.body.insertAdjacentHTML('beforeend', modalHTML);
      
      var modalElement = document.getElementById('galleryModal');
      var carouselElement = document.getElementById('galleryCarousel');
      
      modalElement.modalInstance = new bootstrap.Modal(modalElement);
      modalElement.carouselInstance = new bootstrap.Carousel(carouselElement, {
        interval: false,
        keyboard: true
      });
    },
    
    attachThumbnailEvents: function(context) {
      var modalElement = document.getElementById('galleryModal');
      if (!modalElement) return;
      
      // Recopilar todas las imágenes
      var images = [];
      var thumbnails = context.querySelectorAll('.gallery-thumb');
      
      thumbnails.forEach(function(thumb, idx) {
        if (thumb.dataset.galleryModalProcessed) return;
        thumb.dataset.galleryModalProcessed = 'true';
        
        // Guardar info de la imagen
        var imgData = {
          url: thumb.src,
          alt: thumb.alt || 'Imagen del servicio'
        };
        images.push(imgData);
        
        thumb.addEventListener('click', function(e) {
          e.preventDefault();
          
          // Construir el carousel dinámicamente
          var carouselInner = document.querySelector('#galleryCarousel .carousel-inner');
          if (carouselInner) {
            carouselInner.innerHTML = '';
            
            images.forEach(function(img, i) {
              var isActive = (i === idx) ? 'active' : '';
              var itemHTML = `
                <div class="carousel-item ${isActive}">
                  <img src="${img.url}" 
                       alt="${img.alt}" 
                       class="d-block mx-auto"
                       style="max-height: 90vh; width: auto; object-fit: contain;">
                </div>
              `;
              carouselInner.insertAdjacentHTML('beforeend', itemHTML);
            });
          }
          
          // Resetear y mostrar modal
          var carousel = modalElement.carouselInstance;
          if (carousel) {
            carousel.to(idx);
          }
          
          modalElement.modalInstance.show();
        });
      });
    }
  };
  
})(Drupal);