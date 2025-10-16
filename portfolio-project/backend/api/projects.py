from flask import Blueprint, request, jsonify
from database.models import Project

projects_bp = Blueprint('projects', __name__)

@projects_bp.route('/projects', methods=['GET'])
def get_projects():
    projects = Project.query.order_by(Project.created_at.desc()).all()
    return jsonify([project.to_dict() for project in projects]), 200

@projects_bp.route('/projects', methods=['POST'])
def create_project():
    data = request.json
    new_project = Project(**data)
    new_project.save()
    return jsonify(new_project.to_dict()), 201

@projects_bp.route('/projects/<int:project_id>', methods=['GET'])
def get_project(project_id):
    project = Project.query.get_or_404(project_id)
    return jsonify(project.to_dict()), 200

@projects_bp.route('/projects/<int:project_id>', methods=['PUT'])
def update_project(project_id):
    project = Project.query.get_or_404(project_id)
    data = request.json
    for key, value in data.items():
        setattr(project, key, value)
    project.save()
    return jsonify(project.to_dict()), 200

@projects_bp.route('/projects/<int:project_id>', methods=['DELETE'])
def delete_project(project_id):
    project = Project.query.get_or_404(project_id)
    project.delete()
    return jsonify({'message': 'Project deleted successfully'}), 204