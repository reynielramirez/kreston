mkdir log
git pull
cd web/sites/default/
ls
tail -f log/php-fpm-error.log 
vim log/php-fpm-error.log 
cp /usr/local/bin/composer ./
chmod 755 composer
./composer require drupal/phpmailer_smtp
./composer require drush/drush
vendor/drush/drush/drush cr
vendor/drush/drush/drush pm:uninstall automatic_updates
vendor/drush/drush/drush pm:uninstall package_nmanager
vendor/drush/drush/drush pm:uninstall package_manager
composer require drupal/core-recommended:11.1.7 drupal/core-composer-scaffold:11.1.7 drupal/core-project-message:11.1.7 --update-with-all-dependencies
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush cr
composer require drupal/core-recommended:11.1.8 drupal/core-composer-scaffold:11.1.8 drupal/core-project-message:11.1.8 --update-with-all-dependencies
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush cr
composer require 'drupal/bpmn_io:^2.0'
composer require 'drupal/captcha:^2.0'
composer require 'drupal/easy_email:^3.0'
composer require 'drupal/eca:^2.1'
composer require 'drupal/tagify:^1.2'
composer require 'drupal/trash:^3.0'
composer require 'drupal/drupal_cms_olivero:^1.2'
composer require 'drupal/drupal_cms_starter
composer require 'drupal/drupal_cms_starter'
composer require 'drupal/drupal_cms_olivero:^1.2'
vendor/drush/drush/drush cr
composer require 'drupal/stable:^2.1'
composer require 'drupal/ai:^1.1'
composer require 'drupal/ai_agents:^1.1'
composer require 'drupal/ai_provider_anthropic:^1.1'
composer require 'drupal/date_augmenter:^1.1'
composer require 'drupal/editoria11y:^2.2'
composer require 'drupal/geocoder:^4.30'
composer require 'drupal/geofield:^1.65'
composer require 'drupal/metatag:^2.1'
composer require 'drupal/ai_provider_openai:^1.1'
composer require 'drupal/simple_search_form:^1.7'
composer require 'drupal/sitemap:^2.1'
composer require 'drupal/smart_date:^4.2'
composer require 'drupal/token_or:^2.3'
composer require 'drupal/webform:^6.3@beta'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
composer require 'drupal/symfony_mailer_lite:^2.0'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
composer require 'drupal/gin_toolbar:^2.1'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
composer require 'drupal/klaro:^3.0'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
composer require 'drupal/linkit:^7.0'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
composer require 'drupal/leaflet:^10.3'
composer require 'drupal/yoast_seo:^2.2'
composer require 'drupal/leaflet:^10.3'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
composer require 'drupal/gin:^4.1'
vendor/drush/drush/drush cr
git add .
cd database/
ls
mysqldump -u root -p kreston > kreston18082025.sql
s
ls
cat kreston18082025.sql 
cd ..
git commit -m "Cambio de versión de Drupal a 11.1.8. Desinstalación de los módulos package manager, automatic updates y automatic updates extensions"
git config -global user.mail "raulernestobatista@gmail.com"
git config --global user.mail "raulernestobatista@gmail.com"
git config --global user.name "Raul Batista"
git commit -m "Cambio de versión de Drupal a 11.1.8. Desinstalación de los módulos package manager, automatic updates y automatic updates extensions"
git add .
git push
git pull
vim .git/config 
git push
git pull
git push
git push --help
git pull
cd .git/
cd ..
vim .gitignore 
git pull
git push --force
git add .
git commit -m "Cambio de versión de Drupal a 11.1.8. Desinstalación de los módulos package manager, automatic updates y automatic updates extensions"
git push
cd web/sites/default/
ls
cd ..
git config --global user.mail "raulernestobatista@gmail.com"
cd ..
vim .git/config 
git add web/sites/default/
git add web/sites/default/settings.php 
ls web/sites/
ls web/sites/default/
git remote -v
git remote set-url https://github.com/Multisoft-TI/webSiteKrestonVR.git
git remote set-url origin https://github.com/Multisoft-TI/webSiteKrestonVR.git
git remote -v
git push
cd web/modules/custom/base_structure/
ls
cd templates/
ls
cd ..
cd web/modules/custom/base_structure/
cd templates/
ls
cp -Rf /home/admindebian/templates/* ./
ls -alkh
ls -alh
cd ..
cd themes/custom/
cd kreston/templates/
ls
cd navigation/
ls
cp menu--main.html.twig menu--main.html.twig.bak
cp /home/admindebian/menu--main.html.twig ./
ls -allh
cd ..
cd
vendor/drush/drush/drush cr
cd web/themes/custom/kreston/
ls
cd templates/navigation/
ls
ls -alh
diff menu--main.html.twig menu--main.html.twig.bak 
vim menu--main.html.twig
cd
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/
ls
cd templates/
ls -alh
cd blocks/
ls
ls -alh
cd ../
ls views/
cd views/
ls -alh
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/templates/views/
ls
cp /home/admindebian/about.html.twig ./
cd
vendor/drush/drush/drush cr
git add .
git commit -m "Eliminar bloques de productos o servicios en la pagina principal cuando no tengan contenido. Eliminar selección de idiomas"
git config --global user.name "Raul Batista"
git config --global user.email rbatista@multisoft-ti.com
git commit -m "Eliminar bloques de productos o servicios en la pagina principal cuando no tengan contenido. Eliminar selección de idiomas"
git add .
git commit -m "Eliminar bloques de productos o servicios en la pagina principal cuando no tengan contenido. Eliminar selección de idiomas"
git push
vendor/drush/drush/drush cr
ls
d web/
cd web/
ls
cd sites/
ls
cd default/
ls
cd files/
ls
grep -R transforming ./
grep -R Transforming ./
cd ..
grep -R Transforming ./
cd ..
grep -R Transforming ./
cd ..
grep -R Transforming ./
cd modules/
ls
ls contrib/
cd ..
ls
cd modules/
ls
cd custom/
ls
cd base_structure/
ls
ls templates/
ls templates/blocks/
cd templates/
vim blocks/banner.html.twig 
vim.tiny blocks/banner.html.twig 
vendor/drush/drush/drush cr
cd web/themes/ls
cd web/themes/
ls
cd custom/
ls
ls kreston/
ls
zip -r kreston.zip kreston/
unzip -l kreston.zip 
ls
cd kreston/
cp -Rf /home/admindebian/actualizacion_kreston/kreston/* ./
ls -alh
cd ..
cd..
cd ..
cd modules/
ls
cd custom/
ls
zip -r base_structure.zip base_structure/
unzip -l base_structure.zip 
cd web/modules/custom/base_structure/
ls
cp -Rf /home/admindebian/actualizacion_kreston/base_structure/* ./
cd
vendor/drush/drush/drush cr
vim +111 web/themes/custom/kreston/theme-settings.php 
cd web/themes/custom/kreston/
cp theme-settings.php theme-settings.php.bak
vim +111 theme-settings.php
cd web/themes/custom/kreston/
ls
cd templates/
ls
cd ..
find --iname "hero.css" ./
find -iname "hero.css" ./
find ./ -iname "hero.css"
cd themes/custom/kreston/css/
ls
cp hero.css hero.css.bak
cp /home/admindebian/actualizacion_kreston/hero.css ./
cd ..
find ./ -iname "banner.html.twig"
cd modules/custom/base_structure/templates/blocks/
ls
cp banner.html.twig banner.html.twig.bak
cp /home/admindebian/actualizacion_kreston/banner.html.twig ./
ls -alh
rm -rf banner.html.twig
cp /home/admindebian/actualizacion_kreston/banner.html.twig ./
ls -alh
cd
vendor/drush/drush/drush cr
cd web/
find ./ -iname "products_services.css"
find ./ -iname "services.css"
find ./ -iname "service.css"
cd modules/custom/base_structure/assets/css/
cp products_services.css products_services.css.bak
cp /home/admindebian/actualizacion_kreston/products_services.css ./
ls
ls -alh
cd ../
cd ..
cd ../
cd themes/custom/kreston/css/
ls
cp service.css service.css.bak
cp /home/admindebian/actualizacion_kreston/service.css ./
cd
vendor/drush/drush/drush cr
cd web/themes/custom/
cd kreston/templates/
cd navigation/
ls
vim menu--main.html.twig
cd
vendor/drush/drush/drush cr
ls
ls database/
cp /home/admindebian/kreston_20250903.sql ./
mv kreston_20250903.sql database/
cd database/
mv kreston_20250903.sql kreston20250903.sql
cd ..
git add .
git commit -m "Arreglo del tamaño de los iconos de los servicios, de las imagnes opacas y eliminación del selector de idiomas del menú principal"
git push
git pull --help
git pull --dry-run
git pull
git push
git push --help
git log
git pull
git log --help
vim .git/config 
git log
cd web/modules/custom/base_structure/src/Plugin/
ls
cd Block/
ls
cp ContactsBlock.php ContactsBlock.php.bak
cp /home/admindebian/actualizacion_kreston/ContactsBlock.php ./
cd ..
cd templates/
cd blocks/
ls
cp contacts.html.twig contacts.html.twig.bak
cp /home/admindebian/actualizacion_kreston/contacts.html.twig ./
cd
vendor/drush/drush/drush cr
git add .
git commit -m "Mostrar los enlaces de interes en el footer"
git push
git fetch
git push
git push --force
git pyull
git pull
git push --force
git log
vim .gitignore 
cd web/
grep -R King ./
mysql -u root -pUtddsEsw/*LAW+QeSWW34q+- 
grep -R king ./
grep -R Client\ is\ the\ King ./
cd modules/custom/base_structure/templates/blocks/
vim contacts.html.twig
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/templates/blocks/
vim contacts.html.twig
/var/www/html/kreston/vendor/drush/drush/drush cr
vim contacts.html.twig
/var/www/html/kreston/vendor/drush/drush/drush cr
cd web/
grep -R Client\ is\ the King.\ All\ rights\ reserved ./
cd modules/custom/base_structure/templates/blocks/
vendor/drush/drush/drush cr
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/templates/blocks/
vim.tiny contacts.html.twig
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/templates/blocks/
vim contacts.html.twig
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/templates/blocks/
vim contacts.html.twig
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/templates/blocks/
vim contacts.html.twig
cd
vendor/drush/drush/drush cr
cd web/
grep -R "Your Email" ./
cd modules/custom/base_structure/assets/js/
cp contact-form.js contact-form.js.bak
vim contact-form.js
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/
ls
cd js/
ls
cp news.js news.js.bak
cp /home/admindebian/actualizacion_kreston/news.js ./
cd ..
cd src/Plugin/
ls
cd Block/
ls
cp NewsBlock.php NewsBlock.php.bak
cp /home/admindebian/actualizacion_kreston/NewsBlock.php ./
cd ..
cd templates/blocks/
ls
ls -alh
cp news.html.twig news.html.twig.bak
cp /home/admindebian/actualizacion_kreston/news.html\(4k\).twig news.html.twig
cd ..
ls
cp base_structure.libraries.yml base_structure.libraries.yml.bak
cp /home/admindebian/actualizacion_kreston/base_structure.libraries.yml ./
cd ..
cd themes/custom/kreston/templates/
cd content/
ls
cp node--news.html.twig node--news.html.twig.bak 
cp /home/admindebian/actualizacion_kreston/node--news.html.twig ./
cd ../../../
cd ..
cd modules/custom/
cd base_structure/assets/
cd css/
ls
cp news.css news.css.bak
cp /home/admindebian/actualizacion_kreston/news.css ./
cd ..
cd templates/views/
ls
cp news.html.twig news.html.twig.bak
cp /home/admindebian/actualizacion_kreston/news.html.twig ./
cd
vendor/drush/drush/drush cr
cd web/themes/custom/kreston/templates/content/
ls
cd..
cd ..
cd modules/custom/
cd base_structure/templates/blocks/
ls
cp /home/admindebian/actualizacion_kreston/news.html.twig ./
cd ..
ls
cd views/
ls
cp /home/admindebian/actualizacion_kreston/news.html\(4k\).twig news.html.twig
cd
vendor/drush/drush/drush cr
grep -R Dirección web/
cd web/modules/custom/base_structure/assets/js/
vim contact-form.js
xcd
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
ls
cp /home/admindebian/actualizacion_kreston/contacto/contact_map.css ./
cd ..
cd src/
cd Controller/
ls
cp BaseStructureController.php BaseStructureController.php.bak
cp /home/admindebian/actualizacion_kreston/contacto/BaseStructureController.php ./
cd ..
cd base_structure/
cd templates/views/
ls
cp contact.html.twig contact.html.twig.bak
cp /home/admindebian/actualizacion_kreston/contacto/contact.html.twig ./
cd ..
ls
cp base_structure.module base_structure.module.bak
cp /home/admindebian/actualizacion_kreston/contacto/base_structure.module ./
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/
cd src/
ls
cd Controller/
ls
ls -alh
cd ..
cd templates/views/
ls
ls -alh
cd ..
ls
ls -alh
vim base_structure.module
diff base_structure.module base_structure.module.bak 
diff --help
diff base_structure.module base_structure.module.bak 
ls -alh
cd assets/
ls
cd css/
ls
diff news.css news.css.bak 
cd ..
cd src/Controller/
ls
diff BaseStructureController.php BaseStructureController.php.bak 
cd ..
cd templates/views/
ls
ls -alh
diff contact.html.twig contact.html.twig.bak 
composer require 'drupal/redirect:^1.12'
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush cr
composer require 'drupal/securelogin:^1.18'
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush cr
composer require 'drupal/svg_image:^3.2'
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/src/Controller/
ls
ls -alh
diff BaseStructureController.php BaseStructureController.php.bak 
cd ..
cd Plugin/Form/
ls
cp StaticContentForm.php StaticContentForm.php.bak
cp /home/admindebian/actualizacion_kreston/contacto/StaticContentForm.php ./
cxd
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
ls
cp contact_map.css contact_map.css.bak
cp /home/admindebian/actualizacion_kreston/botones/contact_map.css ./
cd ..
cd ../themes/custom/kreston/css/
ls
cp hero.css hero.css.bak1
cp style.css style.css.bak
cp /home/admindebian/actualizacion_kreston/botones/hero.css ./
cp /home/admindebian/actualizacion_kreston/botones/style.css ./
cd
vendor/drush/drush/drush cr
cd web/modules/custom/
ls
mv base_structure base_structure.bak
cp -Rf /home/admindebian/actualizacion_kreston/base_structure ./
ls -alh base_structure
cd ..
cd themes/custom/
ls
mv kreston kreston.bak
cp -Rf /home/admindebian/actualizacion_kreston/kreston ./
ls -alh
cd
vendor/drush/drush/drush cr
cd web/modules/custom/
ls
rm -rf base_structure
cp -Rf /home/admindebian/actualizacion_kreston/base_structure ./
ls -alh base_structure
cd
vendor/drush/drush/drush cr
cd web
grep -R MultiSoft ./
cd modules/custom/base_structure/templates/blocks/
vim contacts.html.twig 
cd
vendor/drush/drush/drush cr
cd modules/custom/base_structure/templates/blocks/
cd we
cd web
cd modules/custom/base_structure/templates/blocks/
vim contacts.html.twig 
cd web/modules/custom/
ls
rm -rf base_structure.bak/
rm -rf base_structure.zip 
cp -Rf base_structure/ base_structure.bak
rm -rf base_structure
cp -Rf /home/admindebian/actualizacion_kreston/base_structure ./
cd
vendor/drush/drush/drush cr
ls -alh
cd web/modules/custom/
cd base_structure
ls -alh
cd
vendor/drush/drush/drush cr
cd web/modules/ba
cd web/modules/custom/base_structure
ls /home/admindebian/actualizacion_kreston/
cp /home/admindebian/actualizacion_kreston/base_structure/base_structure.libraries.yml ./
cd 
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
ls
cp customers.css customers.css.bak
cp /home/admindebian/actualizacion_kreston/customers.css ./
cp partners.css partners.css.bak
cp /home/admindebian/actualizacion_kreston/partners.css ./
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
ls
vim customers.css
vim.tiny customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
cd
cd web/modules/custom/base_structure/assets/css/
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
cd
cd web/modules/custom/base_structure/assets/css/
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
ls
vim customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim.tiny customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim.tiny customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim.tiny customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css.bak 
vim customers.css
vim customers.css.bak 
vim customers.css
vim customers.css.bak 
diff customers.css customers.css.bak 
vim customers.css
vim.tiny customers.css
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure/assets/css/
vim customers.css
vendor/drush/drush/drush cr
cd web/sites/default/
ls
vim settings.php 
cd web/sites/default/
ls
vim settings.php 
cd
vendor/drush/drush/drush cr
cd web/
grep -R Asociados ./
cd modules/custom/base_structure/templates/blocks/
vim contacts.html.twig 
cd
vendor/drush/drush/drush cr
cd database/
ls
history | grep mysql
mysqldump -u root -p kreston > kreston20250911.sql
cat kreston20250911.sql 
cd 
git add .
cd web/modules/custom/base_structure/assets/css/
ls
cp partners.css partners.css.bak 
cp customers.css customers.css.bak1
cp /home/admindebian/actualizacion_kreston/customers.css ./
cp /home/admindebian/actualizacion_kreston/partners.css ./
vim customers.css
cd
vendor/drush/drush/drush cr
git add .
git commit -m "Actualizando ultimos cambio en los estilos de bloques de clientes y partners"
git push
composer require 'drupal/symfony_mailer_office365:^1.0@alpha'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush office365:refresh
vendor/drush/drush/drush cr
vendor/drush/drush/drush office365:refreshh
vendor/drush/drush/drus
vendor/drush/drush/drush
vendor/drush/drush/drush office365:refresh
cd web/
grep -R marketing@kreston-vr.com ./
cd web/
cd modules/custom/base_structure/assets/js/
ls
cp contact-form.js contact-form.js.bak
cp /home/admindebian/actualizacion_kreston/contact-form.js ./
cd ../css/
cp contacts.css contacts.css.bak
cp /home/admindebian/actualizacion_kreston/contacts.css ./
cd ..
cd templates/blocks/
cp contacts.html.twig contacts.html.twig.bak
cp /home/admindebian/actualizacion_kreston/contacts.html.twig ./
cp news.html.twig news.html.twig.bak
cp /home/admindebian/actualizacion_kreston/news.html.twig ./
cd ../views/
cp news.html.twig news.html.twig.bak
cp /home/admindebian/actualizacion_kreston/news.html_view.twig news.html.twig
cd
vendor/drush/drush/drush cr
cd web/themes/custom/kreston/css/
ls
cp hero.css hero.css.bak
cp /home/admindebian/actualizacion_kreston/hero.css ./
cd 
vendor/drush/drush/drush cr
ls -alh web/
vendor/drush/drush/drush watchdog
vendor/drush/drush/drush watchdog:tail
cd database/
ls
ls -añlh
ls -alh
rm -rf kreston08012025.sql 
rm -rf kreston18082025.sql 
ls
ls -alh
rm -rf kreston20250903.sql 
mysqldump -u root -p kreston > kreston20250911.sql
mysqldump -u root -p kreston > kreston20250919.sql
ls
ls -alh
rm -rf kreston20250911.sql 
ls
ls -alh
cat kreston20250919.sql 
cd ..
vendor/drush/drush/drushcr
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vim web/sites/default/settings.php 
composer require 'drupal/symfony_mailer_lite_graphapi:^1.0'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush watchdog:tail
composer require 'drupal/symfony_mailer_office365:^1.0@alpha'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush watchdog:tail
cd web/sites/default/
ls
vim services.yml 
cd web/sites/
ls
vim development.services.yml 
cd default/
vim settings.php 
vim services.yml 
cd ..
cd
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure
ls
vim base_structure.module
cxd
cd
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure
vim base_structure.module
ls
ls src/
ls src/p
ls src/Plugin/
ls src/Plugin/Form/
vim base_structure.module
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure
cat base_structure.module
ls
cp base_structure.module base_structure.module.bak2
vim.tiny base_structure.module
vim base_structure.module
cd
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure
vim.tiny base_structure.module
cd
vendor/drush/drush/drush cr
vim +32 web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vim  web/modules/custom/base_structure/base_structure.module
cd web/
vim core/modules/contact/src/MailHandler.php
vim.tiny core/modules/contact/src/MailHandler.php
cd
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
cd web/
vim.tiny core/modules/contact/src/MailHandler.php
cd
vendor/drush/drush/drush cr
cd web/modules/custom/base_structure
vim.tiny base_structure.module
cd
vendor/drush/drush/drush cr
vim web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vim web/modules/custom/base_structure/base_structure.module
cd web/
vim.tiny core/modules/contact/src/MailHandler.php
vim +75 core/modules/contact/src/MailHandler.php
vim.tiny web/modules/custom/base_structure/base_structure.module
cd
vim.tiny web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vim.tiny web/modules/custom/base_structure/base_structure.module
grep -R Asociados ./
cd web/modules/custom/base_structure/templates/blocks/
ls
vim contacts.html.twig
cd
vendor/drush/drush/drush cr
grep -R Frecuentes ./
grep -R Frecuentes web/modules/|less
vim web/modules/custom/base_structure/base_structure.routing.yml 
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vim.tiny web/modules/custom/base_structure/base_structure.module
cd vendor/drush/drush/
drush ev "watchdog_watchdog()->reset()"
ls
cd
drush ev "watchdog_watchdog()->reset()"
vendor/drush/drush/drush ev "watchdog_watchdog()->reset()"
vim .bashrc 
drush watchdog:tail
cd web/modules/custom/base_structure/src/Plugin/Form/
vim StaticContentForm.php 
ls
cd ..
vim base_structure.module
composer require 'drupal/watchdog_watchdog:^2.0'
vendor/drush/drush/drush cr
vendor/drush/drush/drush updatedb
vendor/drush/drush/drush watchdog:show
vendor/drush/drush/drush watchdog
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure
vim base_structure.module 
cat /home/admindebian/actualizacion_multisoft/base_structure.module 
cp base_structure.module base_structure.module.bak
vim.tiny base_structure.module
cd
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
vim  web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure
ls
cp base_structure.module base_structure.module.bak1
vim base_structure.module
vim.tiny base_structure.module
cd
vendor/drush/drush/drush cr
vim +293  web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush cr
vim +293  web/modules/custom/base_structure/base_structure.module
cd web/modules/custom/base_structure
cp base_structure.module.bak1 base_structure.module
vim.tiny base_structure.module
vim base_structure.module
cd
vendor/drush/drush/drush cr
vim +293  web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush cr
vim +261  web/modules/custom/base_structure/base_structure.module
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
tail -f log/php-fpm-error.log 
vendor/drush/drush/drush watchdog:tail
vendor/drush/drush/drush php:eval "Drupal::service('plugin.manager.mail')->mail('system', 'test', 'rbatista@mltisoft-ti.com', 'es', ['test']);"
vendor/drush/drush/drush watchdog:tail
vendor/drush/drush/drush php:eval "Drupal::service('plugin.manager.mail')->mail('system', 'test', 'rbatista@mltisoft-ti.com', 'es', ['test']);"
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/base_structure/
vim base_structure.module.bak1
vim base_structure.module.bak
vim base_structure.module.bak1
cp base_structure.module.bak1 base_structure.module
vim.tiny base_structure.module
cd
vendor/drush/drush/drush cr
vendor/drush/drush/drush watchdog:tail
cd web/modules/custom/
ls
cp -Rf base_structure base_structure.bak1
cp /home/admindebian/actualizacion_kreston/base_structure.zip ./
rm -rf base_structure
unzip base_structure.zip 
drush c
vim .bashrc 
drush cr
cd web/modules/custom/
ls
rm -rf base_structure.zip 
cp /home/admindebian/actualizacion_kreston/base_structure.zip ./
rm -rf base_structure
unzip base_structure.zip 
drush cr
ls
vim web/themes/custom/kreston/kreston.libraries.yml 
drush cr
vim web/themes/custom/kreston/kreston.libraries.yml 
drush cr
cd web/modules/custom/base_structure/src/Plugin/Form/
ls
vim FeedbackForm.php 
drush cr
vim FeedbackForm.php 
vim.tiny FeedbackForm.php 
drush cr
cd web/modules/custom/base_structure/src/Plugin/Form/
vim FeedbackForm.php 
cd
grep -R SEND ./
cd database/
ls
rm -rf kreston20250919.sql 
cd
grep -R SEND ./
grep -R SEND ./|less
grep -R SEND\ MESSAGE ./|less
grep -R SEND\ MESSAGE ./
cd web/modules/custom/base_structure/templates/blocks/
ls
vim contacts.html.twig
cd ..
ls
sl blocks/
ls blocks/
vim blocks/contacts.html.twig
vim views/contact.html.twig 
CD
cd
cd web/modules/custom/base_structure/src/Plugin/Form/
ls
vim SubscribeForm.php 
drush cr
vim FeedbackForm.php 
grep -R Desarrollado ./
vim.tiny web/modules/custom/base_structure/templates/blocks/contacts.html.twig
drush --help
drush list
drush uinf developer
drush upwd Developer
drush upwd Developer "uYrTG57+Lsw(e4DSq*PqW2"
drush uinf editormx
drush upwd editormx "hDYteR34Ds/yt/*LPs2WT4"
ls
cd web/
ls
ls sites/default/
ls
ls modules/
ls modules/contrib/
cd ..
grep -R "Content-Security-Policy" web/modules web/themes
drush cr
grep -R "Content-Security-Policy" web/modules web/themes
drush cr
