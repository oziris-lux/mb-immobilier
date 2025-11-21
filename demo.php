<!DOCTYPE html>
<html lang="fr">
<?php $title = "MB IMMOBILIER"; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="navar.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #71B280 0%, #134E5E 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            margin-top: 50px;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(45deg, #08914c, #05cf7b);
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #333;
            font-size: 2.2em;
            margin-bottom: 15px;
            text-align: center;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Controls */
        .controls {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #667eea;
        }

        select {
            padding: 10px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        /* Button Styles */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background-color: white;
            color: black;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(8, 145, 76, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-edit {
            background: #ffc107;
            color: #212529;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-small {
            padding: 8px 16px;
            font-size: 12px;
            margin: 0 2px;
        }

        /* Loading */
        .loading {
            display: none;
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
        }

        /* Cards Grid - PLUS COMPACT */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .property-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            position: relative;
            cursor: pointer;
            height: 320px;
        }

        .property-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Status Badges */
        .status-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .status-disponible {
            background: #28a745;
            color: white;
        }

        .status-loue {
            background: #ffc107;
            color: #000;
        }

        .status-vendu {
            background: #dc3545;
            color: white;
        }

        /* Card Media - PLUS PETIT */
        .card-media {
            position: relative;
            height: 160px;
            overflow: hidden;
        }

        .card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .property-card:hover .card-media img {
            transform: scale(1.05);
        }

        .media-count {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 10px;
            font-size: 11px;
        }

        /* Card Content - PLUS COMPACT */
        .card-content {
            padding: 15px;
        }

        .card-title {
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-price {
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .card-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 12px;
        }

        .card-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #666;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .card-btn {
            flex: 1;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .card-btn-edit {
            background: #17a2b8;
            color: white;
        }

        .card-btn-delete {
            background: #dc3545;
            color: white;
        }

        .card-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Popup Overlay */
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .popup-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Popup Form */
        .popup-form {
            background: white;
            border-radius: 15px;
            width: 95%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: popupIn 0.3s ease-out;
        }

        @keyframes popupIn {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(-20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* Modal de détail */
        .detail-modal {
            background: white;
            border-radius: 15px;
            width: 95%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: popupIn 0.3s ease-out;
        }

        .detail-header {
            padding: 20px;
            border-bottom: 1px solid #e1e5e9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-header h2 {
            color: #333;
            font-size: 1.4em;
            margin: 0;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 30px;
            color: #999;
            cursor: pointer;
            transition: color 0.3s;
            padding: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #333;
        }

        .detail-content {
            padding: 0;
        }

        /* Galerie de médias */
        .media-gallery {
            position: relative;
            height: 400px;
            overflow: hidden;
            border-radius: 15px 15px 0 0;
        }

        .gallery-main {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .gallery-main img,
        .gallery-main video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-thumbnails {
            display: flex;
            gap: 8px;
            padding: 15px;
            overflow-x: auto;
            background: #f8f9fa;
            border-top: 1px solid #e1e5e9;
        }

        .thumbnail {
            width: 80px;
            height: 60px;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        .thumbnail.active {
            border-color: #667eea;
        }

        .thumbnail img,
        .thumbnail video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
        }

        .gallery-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s;
            z-index: 2;
        }

        .gallery-nav:hover {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .gallery-prev {
            left: 15px;
        }

        .gallery-next {
            right: 15px;
        }

        /* Informations détaillées */
        .detail-info {
            padding: 20px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        .detail-description {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .detail-description h4 {
            margin-bottom: 8px;
            color: #333;
        }

        /* Form Styles */
        .form-content {
            padding: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Photo Upload */
        .photo-upload-area {
            border: 2px dashed #667eea;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8f9ff;
        }

        .photo-upload-area:hover {
            background: #eef1ff;
            border-color: #764ba2;
        }

        .photo-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 8px;
            margin-top: 12px;
        }

        .photo-preview {
            position: relative;
            height: 80px;
            border-radius: 6px;
            overflow: hidden;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-remove {
            position: absolute;
            top: 3px;
            right: 3px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e1e5e9;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            grid-column: 1 / -1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .cards-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .media-gallery {
                height: 300px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .property-card {
                height: 300px;
            }
        }
    </style>
</head>

<body>
    <?php include 'navbar.php' ?>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🏠 MB IMMOBILIER</h1>
            <div class="header-content">
                <button class="btn btn-primary" onclick="openPopup()">
                    ➕ Ajouter une Maison
                </button>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="controls">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Rechercher...">
            </div>
            <select id="statusFilter">
                <option value="">Tous les statuts</option>
                <option value="disponible">Disponible</option>
                <option value="loue">Loué</option>
                <option value="vendu">Vendu</option>
            </select>
            <select id="typeFilter">
                <option value="">Tous les types</option>
                <option value="maison">Maison</option>
                <option value="villa">Villa</option>
                <option value="appartement">Appartement</option>
            </select>
        </div>

        <!-- Loading -->
        <div id="loading" class="loading" style="display: none;">
            <div>⏳ Chargement en cours...</div>
        </div>

        <!-- Properties Grid -->
        <div class="cards-grid" id="propertiesGrid">
            <!-- Les cartes des maisons seront générées ici -->
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
            <div style="font-size: 60px; margin-bottom: 15px;">🏘️</div>
            <h3 style="margin-bottom: 10px;">Aucune maison enregistrée</h3>
            <p style="margin-bottom: 20px; color: #666;">Commencez par ajouter votre première maison</p>
            <button class="btn btn-primary" onclick="openPopup()">
                ➕ Ajouter ma première maison
            </button>
        </div>
    </div>

    <!-- Popup d'enregistrement -->
    <div id="popupOverlay" class="popup-overlay" onclick="closePopup()">
        <div class="popup-form" onclick="event.stopPropagation()">
            <div class="detail-header">
                <h2 id="popupTitle">➕ Ajouter une Maison</h2>
                <button class="close-btn" onclick="closePopup()">&times;</button>
            </div>
            <div class="form-content">
                <form id="propertyForm" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Titre *</label>
                            <input type="text" id="title" name="title" required
                                placeholder="Ex: Belle villa avec piscine">
                        </div>
                        <div class="form-group">
                            <label for="type">Type *</label>
                            <select id="type" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="maison">Maison</option>
                                <option value="villa">Villa</option>
                                <option value="appartement">Appartement</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">Ville *</label>
                            <input type="text" id="city" name="city" required placeholder="Ex: Abidjan">
                        </div>
                        <div class="form-group">
                            <label for="price">Prix (FCFA) *</label>
                            <input type="number" id="price" name="price" required placeholder="Ex: 50000000">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="surface">Surface (m²) *</label>
                            <input type="number" id="surface" name="surface" required placeholder="Ex: 150">
                        </div>
                        <div class="form-group">
                            <label for="rooms">Pièces *</label>
                            <input type="number" id="rooms" name="rooms" required placeholder="Ex: 4">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status">Statut *</label>
                        <select id="status" name="status" required>
                            <option value="disponible">Disponible</option>
                            <option value="loue">Loué</option>
                            <option value="vendu">Vendu</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"
                            placeholder="Description de la maison..."></textarea>
                    </div>

                    <!-- Section Photos -->
                    <div class="form-group">
                        <label>Photos</label>
                        <div class="photo-upload-area" onclick="document.getElementById('photoInput').click()">
                            <div style="font-size: 30px; margin-bottom: 8px;">📸</div>
                            <div style="font-weight: bold; margin-bottom: 4px;">Ajouter des photos</div>
                            <small style="color: #666;">Formats: JPG, PNG, GIF</small>
                        </div>
                        <input type="file" id="photoInput" name="photos[]" multiple accept="image/*"
                            style="display: none;" onchange="previewPhotos(this)">
                        <div id="photoPreviewContainer" class="photo-preview-container"></div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closePopup()">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-primary">
                            💾 Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de détail -->
    <div id="detailModal" class="popup-overlay" onclick="closeDetailModal()">
        <div class="detail-modal" onclick="event.stopPropagation()">
            <div class="detail-header">
                <h2 id="detailTitle">Détails de la maison</h2>
                <button class="close-btn" onclick="closeDetailModal()">&times;</button>
            </div>
            <div class="detail-content">
                <!-- Galerie de médias -->
                <div class="media-gallery">
                    <div class="gallery-main" id="galleryMain">
                        <!-- Le média principal sera inséré ici -->
                    </div>
                    <button class="gallery-nav gallery-prev" onclick="prevMedia()">❮</button>
                    <button class="gallery-nav gallery-next" onclick="nextMedia()">❯</button>
                </div>
                <div class="gallery-thumbnails" id="galleryThumbnails">
                    <!-- Les miniatures seront générées ici -->
                </div>

                <!-- Informations détaillées -->
                <div class="detail-info">
                    <div class="detail-grid" id="detailGrid">
                        <!-- Les informations seront générées ici -->
                    </div>

                    <div class="detail-description">
                        <h4>Description</h4>
                        <p id="detailDescription"></p>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-secondary" onclick="closeDetailModal()">
                            Fermer
                        </button>
                        <button class="btn card-btn-edit" onclick="editCurrentHouse()">
                            ✏️ Modifier
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    // URL de base pour les requêtes API
const API_BASE = 'traitement_immobilier.php';

// Données globales
let houses = [];
let filesToUpload = [];
let currentEditId = null;
let currentDetailHouse = null;
let currentMediaIndex = 0;

// Chargement initial
document.addEventListener('DOMContentLoaded', function () {
    loadProperties();
    setupEventListeners();
});

// Configuration des écouteurs d'événements
function setupEventListeners() {
    // Soumission du formulaire
    document.getElementById('propertyForm').addEventListener('submit', handleFormSubmit);

    // Recherche et filtres
    document.getElementById('searchInput').addEventListener('input', searchProperties);
    document.getElementById('statusFilter').addEventListener('change', filterProperties);
    document.getElementById('typeFilter').addEventListener('change', filterProperties);

    // Navigation au clavier
    document.addEventListener('keydown', handleKeyboardNavigation);

    // Écouteur pour les photos
    const photoInput = document.getElementById('photoInput');
    if (photoInput) {
        photoInput.addEventListener('change', function() {
            previewPhotos(this);
        });
    }
}

// Charger les propriétés depuis le serveur
async function loadProperties() {
    showLoading(true);

    try {
        const formData = new FormData();
        formData.append('action', 'get_properties');

        const response = await fetch(API_BASE, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            houses = data.data;
            displayPropertiesAsCards();
        } else {
            showNotification('Erreur: ' + data.message, 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur de connexion au serveur', 'error');
    } finally {
        showLoading(false);
    }
}

// Gérer la soumission du formulaire
async function handleFormSubmit(e) {
    e.preventDefault();

    const formData = new FormData();
    const isEdit = currentEditId !== null;

    // Ajouter l'action
    formData.append('action', isEdit ? 'update' : 'add');
    if (isEdit) {
        formData.append('id', currentEditId);
    }

    // Ajouter les données du formulaire
    formData.append('titre', document.getElementById('title').value);
    formData.append('type_bien', document.getElementById('type').value);
    formData.append('ville', document.getElementById('city').value);
    formData.append('prix', document.getElementById('price').value);
    formData.append('surface', document.getElementById('surface').value);
    formData.append('pieces', document.getElementById('rooms').value);
    formData.append('statut', document.getElementById('status').value);
    formData.append('description', document.getElementById('description').value);

    // Ajouter les fichiers
    for (let i = 0; i < filesToUpload.length; i++) {
        formData.append('photos[]', filesToUpload[i]);
    }

    showLoading(true);

    try {
        const response = await fetch(API_BASE, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showNotification(result.message, 'success');
            await loadProperties();
            closePopup();
        } else {
            showNotification(result.message, 'error');
        }

    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur de connexion au serveur', 'error');
    } finally {
        showLoading(false);
    }
}

// Supprimer une propriété
async function deleteProperty(propertyId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette maison ?')) {
        return;
    }

    showLoading(true);

    try {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', propertyId);

        const response = await fetch(API_BASE, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showNotification(result.message, 'success');
            await loadProperties();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur de suppression', 'error');
    } finally {
        showLoading(false);
    }
}

// Afficher les propriétés en cartes
function displayPropertiesAsCards(data = null) {
    const propertiesToDisplay = data || houses;
    const grid = document.getElementById('propertiesGrid');
    const emptyState = document.getElementById('emptyState');

    if (propertiesToDisplay.length === 0) {
        grid.innerHTML = '';
        emptyState.style.display = 'block';
        return;
    }

    emptyState.style.display = 'none';
    let html = '';

    propertiesToDisplay.forEach(house => {
        const statusText = {
            'disponible': 'Disponible',
            'loue': 'Loué',
            'vendu': 'Vendu'
        }[house.statut];

        const photos = house.photos ? house.photos.split('|').filter(photo => photo.trim() !== '') : [];
        const mainPhoto = photos.length > 0 ? `uploads/immobilier/${photos[0]}` : 'https://via.placeholder.com/400x300/ccc/white?text=No+Image';

        html += `
            <div class="property-card" onclick="showHouseDetail(${house.id})">
                <div class="status-badge status-${house.statut}">
                    ${statusText}
                </div>
                <div class="card-media">
                    <img src="${mainPhoto}" alt="${house.titre}">
                    ${photos.length > 1 ? `<div class="media-count">+${photos.length - 1}</div>` : ''}
                </div>
                <div class="card-content">
                    <div class="card-title">${house.titre}</div>
                    <div class="card-price">${formatPrice(house.prix)}</div>
                    <div class="card-details">
                        <div class="card-detail">🏠 ${house.type_bien}</div>
                        <div class="card-detail">📍 ${house.ville}</div>
                        <div class="card-detail">📐 ${house.surface} m²</div>
                        <div class="card-detail">🚪 ${house.pieces} pièces</div>
                    </div>
                    <div class="card-actions">
                        <button class="card-btn card-btn-edit" onclick="event.stopPropagation(); editProperty(${house.id})">
                            ✏️ Modifier
                        </button>
                        <button class="card-btn card-btn-delete" onclick="event.stopPropagation(); deleteProperty(${house.id})">
                            🗑️ Supprimer
                        </button>
                    </div>
                </div>
            </div>
        `;
    });

    grid.innerHTML = html;
}

// Recherche de propriétés
function searchProperties() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();

    if (searchTerm === '') {
        displayPropertiesAsCards();
        return;
    }

    const filtered = houses.filter(house =>
        house.titre.toLowerCase().includes(searchTerm) ||
        house.ville.toLowerCase().includes(searchTerm) ||
        house.prix.toString().includes(searchTerm) ||
        house.type_bien.toLowerCase().includes(searchTerm)
    );

    displayPropertiesAsCards(filtered);
}

// Filtrer les propriétés
function filterProperties() {
    const statusFilter = document.getElementById('statusFilter').value;
    const typeFilter = document.getElementById('typeFilter').value;

    const filtered = houses.filter(house => {
        const matchStatus = !statusFilter || house.statut === statusFilter;
        const matchType = !typeFilter || house.type_bien === typeFilter;
        return matchStatus && matchType;
    });

    displayPropertiesAsCards(filtered);
}

// Afficher les détails d'une maison
function showHouseDetail(houseId) {
    const house = houses.find(h => h.id == houseId);
    if (!house) return;

    currentDetailHouse = house;
    currentMediaIndex = 0;

    document.getElementById('detailTitle').textContent = house.titre;
    displayGallery(house);
    displayHouseInfo(house);

    document.getElementById('detailModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Afficher la galerie
function displayGallery(house) {
    const mainContainer = document.getElementById('galleryMain');
    const thumbnailsContainer = document.getElementById('galleryThumbnails');

    const photos = house.photos ? house.photos.split('|').filter(photo => photo.trim() !== '') : [];

    if (photos.length === 0) {
        mainContainer.innerHTML = '<div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f8f9fa; color: #666;">Aucune photo disponible</div>';
        thumbnailsContainer.innerHTML = '';
        return;
    }

    const currentPhoto = photos[currentMediaIndex];
    mainContainer.innerHTML = `
        <img src="uploads/immobilier/${currentPhoto}" alt="Photo principale" style="width: 100%; height: 100%; object-fit: cover;">
    `;

    thumbnailsContainer.innerHTML = '';
    photos.forEach((photo, index) => {
        const thumbnail = document.createElement('div');
        thumbnail.className = `thumbnail ${index === currentMediaIndex ? 'active' : ''}`;
        thumbnail.onclick = () => changeMedia(index);
        thumbnail.innerHTML = `<img src="uploads/immobilier/${photo}" alt="Miniature ${index + 1}">`;
        thumbnailsContainer.appendChild(thumbnail);
    });
}

// Afficher les informations détaillées
function displayHouseInfo(house) {
    const grid = document.getElementById('detailGrid');
    const description = document.getElementById('detailDescription');

    const statusText = {
        'disponible': 'Disponible',
        'loue': 'Loué',
        'vendu': 'Vendu'
    }[house.statut];

    grid.innerHTML = `
        <div class="info-item">
            <div class="info-label">Type</div>
            <div class="info-value">${house.type_bien}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Ville</div>
            <div class="info-value">${house.ville}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Prix</div>
            <div class="info-value">${formatPrice(house.prix)}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Surface</div>
            <div class="info-value">${house.surface} m²</div>
        </div>
        <div class="info-item">
            <div class="info-label">Pièces</div>
            <div class="info-value">${house.pieces}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Statut</div>
            <div class="info-value">${statusText}</div>
        </div>
    `;

    description.textContent = house.description || 'Aucune description disponible.';
}

// Navigation dans la galerie
function changeMedia(index) {
    currentMediaIndex = index;
    displayGallery(currentDetailHouse);
}

function nextMedia() {
    const photos = currentDetailHouse.photos ? currentDetailHouse.photos.split('|').filter(photo => photo.trim() !== '') : [];
    if (photos.length > 0) {
        currentMediaIndex = (currentMediaIndex + 1) % photos.length;
        displayGallery(currentDetailHouse);
    }
}

function prevMedia() {
    const photos = currentDetailHouse.photos ? currentDetailHouse.photos.split('|').filter(photo => photo.trim() !== '') : [];
    if (photos.length > 0) {
        currentMediaIndex = currentMediaIndex > 0 ? currentMediaIndex - 1 : photos.length - 1;
        displayGallery(currentDetailHouse);
    }
}

// Gestion des popups
function openPopup(houseId = null) {
    if (houseId) {
        document.getElementById('popupTitle').textContent = '✏️ Modifier la Maison';
        populateForm(houseId);
        currentEditId = houseId;
    } else {
        document.getElementById('popupTitle').textContent = '➕ Ajouter une Maison';
        document.getElementById('propertyForm').reset();
        document.getElementById('photoPreviewContainer').innerHTML = '';
        filesToUpload = [];
        currentEditId = null;
    }

    document.getElementById('popupOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closePopup() {
    const popup = document.getElementById('popupOverlay');
    if (popup) {
        popup.classList.remove('active');
        document.body.style.overflow = 'auto';

        // Réinitialiser le formulaire
        document.getElementById('propertyForm').reset();
        document.getElementById('photoPreviewContainer').innerHTML = '';
        filesToUpload = [];
        currentEditId = null;
    }
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.remove('active');
    document.body.style.overflow = 'auto';
    currentDetailHouse = null;
    currentMediaIndex = 0;
}

// Prévisualisation des photos
function previewPhotos(input) {
    const container = document.getElementById('photoPreviewContainer');
    
    // Ajouter les nouveaux fichiers aux existants
    const newFiles = Array.from(input.files);
    filesToUpload = [...filesToUpload, ...newFiles];
    
    // Réinitialiser l'input pour permettre de nouvelles sélections
    input.value = '';
    
    // Mettre à jour l'affichage
    previewPhotosFromArray();
}

// Afficher les prévisualisations
function previewPhotosFromArray() {
    const container = document.getElementById('photoPreviewContainer');
    container.innerHTML = '';

    if (filesToUpload.length === 0) {
        container.innerHTML = '<div style="text-align: center; color: #666; padding: 10px;">Aucune photo sélectionnée</div>';
        return;
    }

    filesToUpload.forEach((file, index) => {
        const reader = new FileReader();

        reader.onload = function (e) {
            const preview = document.createElement('div');
            preview.className = 'photo-preview';
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <button type="button" class="photo-remove" onclick="removePhoto(${index})">&times;</button>
            `;
            container.appendChild(preview);
        };

        reader.readAsDataURL(file);
    });
}

// Supprimer une photo
function removePhoto(index) {
    filesToUpload.splice(index, 1);
    previewPhotosFromArray();
}

// Remplir le formulaire pour modification
function populateForm(houseId) {
    const house = houses.find(h => h.id == houseId);
    if (!house) return;

    document.getElementById('title').value = house.titre;
    document.getElementById('type').value = house.type_bien;
    document.getElementById('city').value = house.ville;
    document.getElementById('price').value = house.prix;
    document.getElementById('surface').value = house.surface;
    document.getElementById('rooms').value = house.pieces;
    document.getElementById('status').value = house.statut;
    document.getElementById('description').value = house.description || '';

    document.getElementById('photoPreviewContainer').innerHTML = '';
    filesToUpload = [];
}

// Modifier une propriété
function editProperty(houseId) {
    openPopup(houseId);
}

function editCurrentHouse() {
    if (currentDetailHouse) {
        closeDetailModal();
        editProperty(currentDetailHouse.id);
    }
}

// Utilitaires
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 1001;
        font-weight: 600;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function showLoading(show) {
    document.getElementById('loading').style.display = show ? 'block' : 'none';
}

// Navigation au clavier
function handleKeyboardNavigation(e) {
    if (document.getElementById('detailModal').classList.contains('active')) {
        if (e.key === 'ArrowLeft') {
            prevMedia();
        } else if (e.key === 'ArrowRight') {
            nextMedia();
        } else if (e.key === 'Escape') {
            closeDetailModal();
        }
    }
}
</script>
</body>

</html>