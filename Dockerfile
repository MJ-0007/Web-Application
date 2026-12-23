FROM php:8.6.1-cli 

# Set Working Directory 
WORKDIR /app

#Copy Your Project files into the conatiner 
COPY . /app 

# Expose Render's default Port 
EXPOSE 10000

# Start PHP's build in web server listening on all interfaces (0.0.0.0)
CMD ["php", "-S", "0.0.0.0:10000"]