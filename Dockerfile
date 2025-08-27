FROM wordpress:latest

# Copy your WordPress files over the default ones
COPY . /var/www/html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

# Ensure wp-content directory has proper permissions
RUN chown -R www-data:www-data /var/www/html/wp-content
RUN chmod -R 775 /var/www/html/wp-content