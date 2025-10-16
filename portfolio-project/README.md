# portfolio-project

This project is a dynamic website that showcases multiple coding projects with a modern 3D user interface. It is built using Python for the backend, JavaScript for the frontend, HTML and CSS for the layout and styling, and PHP for additional backend functionality. The project utilizes free online cloud storage for database management.

## Project Structure

```
portfolio-project
├── backend
│   ├── api
│   ├── config
│   ├── database
│   └── requirements.txt
├── frontend
│   ├── public
│   └── src
│   └── package.json
├── php
│   ├── includes
│   └── index.php
├── docker-compose.yml
└── README.md
```

## Features

- **Backend**: 
  - RESTful API built with Python (Flask).
  - User authentication and project management.
  - Database models defined using an ORM.

- **Frontend**: 
  - React components for a dynamic user interface.
  - 3D scene rendering capabilities.
  - Responsive design with modern CSS.

- **PHP Integration**: 
  - Handles additional backend logic and database connections.

## Getting Started

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd portfolio-project
   ```

2. Set up the backend:
   - Navigate to the `backend` directory and install the required Python packages:
     ```bash
     pip install -r requirements.txt
     ```

3. Set up the frontend:
   - Navigate to the `frontend` directory and install the npm packages:
     ```bash
     npm install
     ```

4. Run the application using Docker:
   ```bash
   docker-compose up
   ```

## Contributing

Contributions are welcome! Please open an issue or submit a pull request for any enhancements or bug fixes.

## License

This project is licensed under the MIT License. See the LICENSE file for more details.