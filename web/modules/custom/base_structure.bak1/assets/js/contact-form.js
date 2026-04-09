(function ($, Drupal) {
  'use strict';

  Drupal.behaviors.contactFormStyling = {
    attach: function (context, settings) {
      // Función para aplicar estilos al formulario
      function applyContactFormStyles($form) {
        // Agregar clases a los inputs de texto
        $form.find('input[type="text"], input[type="email"], input[type="tel"], select').each(function () {
          $(this).addClass('form-control futura-book py-3');
        });

        // Agregar clases a los textareas
        $form.find('textarea').each(function () {
          $(this).addClass('form-control futura-book py-3');
        });

        // Agregar clases a los botones de envío
        $form.find('input[type="submit"], button[type="submit"]').each(function () {
          $(this).addClass('btn form-btn bg-secondary-152 text-white futura-book px-5 py-3');
        });

        // Agregar clases a los contenedores de elementos
        $form.find('.form-item, .form-wrapper').each(function () {
          $(this).addClass('mb-3');
        });

        // Agregar placeholders específicos por tipo de campo
        $form.find('input[name="name"], input[data-drupal-selector="edit-name"]').each(function () {
          $(this).attr('placeholder', 'Tu nombre');
        });

        $form.find('input[name="mail"], input[data-drupal-selector="edit-mail"]').each(function () {
          $(this).attr('placeholder', 'Tu correo electrónico');
        });

        $form.find('input[name="subject"], input[data-drupal-selector="edit-subject"]').each(function () {
          $(this).attr('placeholder', 'Asunto');
        });

        $form.find('textarea[name*="message"], textarea[data-drupal-selector*="edit-message"]').each(function () {
          $(this).attr('placeholder', 'Tu mensaje');
          $(this).attr('rows', '5');
        });

        // Para webforms, buscar por nombres específicos
        $form.find('input[name="webform_name"]').each(function () {
          $(this).attr('placeholder', 'Tu nombre');
        });

        $form.find('input[name="webform_email"]').each(function () {
          $(this).attr('placeholder', 'Tu correo electrónico');
        });

        $form.find('input[name="webform_subject"]').each(function () {
          $(this).attr('placeholder', 'Asunto');
        });

        $form.find('textarea[name="webform_message"]').each(function () {
          $(this).attr('placeholder', 'Tu mensaje');
          $(this).attr('rows', '4');
        });

        // Ocultar labels si están presentes (opcional)
        $form.find('label').each(function () {
          $(this).hide();
        });

        // Ocultar descripciones si están presentes (opcional)
        $form.find('.description').each(function () {
          $(this).hide();
        });

        // Ocultar elementos de validación visual si están presentes
        $form.find('.form-required').each(function () {
          $(this).hide();
        });
      }

      // Intentar aplicar estilos inmediatamente (sin .once())
      $('#contact-message-feedback-form-form', context).each(function () {
        var $form = $(this);
        if (!$form.hasClass('contact-form-styled')) {
          $form.addClass('contact-form-styled');
          applyContactFormStyles($form);
        }
      });

      // También buscar por otros selectores posibles
      $('form[id*="contact"], form[id*="feedback"], form[id*="message"]', context).each(function () {
        var $form = $(this);
        if (!$form.hasClass('contact-form-styled')) {
          $form.addClass('contact-form-styled');
          applyContactFormStyles($form);
        }
      });

      // Si no se encuentra el formulario, intentar después de un delay
      setTimeout(function() {
        var $contactForm = $('#contact-message-feedback-form-form');
        if ($contactForm.length > 0 && !$contactForm.hasClass('contact-form-styled')) {
          $contactForm.addClass('contact-form-styled');
          applyContactFormStyles($contactForm);
        }
      }, 1000);

      // También escuchar cambios en el DOM (para formularios que se cargan dinámicamente)
      if (typeof MutationObserver !== 'undefined') {
        var observer = new MutationObserver(function(mutations) {
          mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
              mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1 && node.tagName === 'FORM') {
                  var $form = $(node);
                  if ($form.attr('id') === 'contact-message-feedback-form-form' && !$form.hasClass('contact-form-styled')) {
                    $form.addClass('contact-form-styled');
                    applyContactFormStyles($form);
                  }
                }
              });
            }
          });
        });

        observer.observe(document.body, {
          childList: true,
          subtree: true
        });
      }
    }
  };

})(jQuery, Drupal);

// Mostrar u ocultar el botón según la posición de scroll
window.addEventListener('scroll', function() {
    const backToTopButton = document.getElementById('backToTop');
    if (window.pageYOffset > 300) {
        backToTopButton.classList.add('show');
    } else {
        backToTopButton.classList.remove('show');
    }
});