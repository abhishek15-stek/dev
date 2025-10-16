import os

# Database configuration
DATABASE_URL = os.getenv('DATABASE_URL', 'sqlite:///db.sqlite3')

# API settings
API_KEY = os.getenv('API_KEY', 'your_api_key_here')
DEBUG = os.getenv('DEBUG', 'True') == 'True'

# Other configurations
SECRET_KEY = os.getenv('SECRET_KEY', 'your_secret_key_here')