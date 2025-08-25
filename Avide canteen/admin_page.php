<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Administration des repas</title>
  <!-- Intégration de Bootstrap CSS pour le style -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<style>
    
button{
    width: 20%;
    padding: 12px;
    background: #00704a;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-size: 16px;
    color: #fff;
    font-weight: 500;
    margin-bottom: 20px;
    transition: 0.5s;
}
button:hover{
    background: #005d3b;
}

</style>


<body>
<div class="container mt-4">
  <h1>Gestion des repas</h1>
  <!-- Bouton pour ouvrir la modal d'ajout -->
  <button class="btn btn-success mb-2" data-toggle="modal" data-target="#addModal">
    Ajouter un repas
  </button>

  <button onclick="window.location.href='logout.php'"><i class="ri-logout-box-r-line"></i>Logout</button>

  <!-- Tableau des repas -->
  <table class="table table-striped" id="mealsTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Les lignes du tableau seront insérées dynamiquement via AJAX -->
    </tbody>
  </table>
</div>

<!-- Modal : Ajouter un repas -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="addMealForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel">Ajouter un repas</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="add_name">Nom</label>
            <input type="text" class="form-control" id="add_name" name="name" required>
          </div>
          <div class="form-group">
            <label for="add_description">Description</label>
            <textarea class="form-control" id="add_description" name="description" rows="3" required></textarea>
          </div>
          <div class="form-group">
            <label for="add_price">Prix</label>
            <input type="number" step="0.01" class="form-control" id="add_price" name="price" required>
          </div>
          <div class="form-group">
            <label for="add_image">Image</label>
            <input type="file" class="form-control-file" id="add_image" name="image" accept="image/*" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Ajouter</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal : Modifier un repas -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="editMealForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Modifier le repas</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id" name="id">
          <div class="form-group">
            <label for="edit_name">Nom</label>
            <input type="text" class="form-control" id="edit_name" name="name" required>
          </div>
          <div class="form-group">
            <label for="edit_description">Description</label>
            <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
          </div>
          <div class="form-group">
            <label for="edit_price">Prix</label>
            <input type="number" step="0.01" class="form-control" id="edit_price" name="price" required>
          </div>
          <div class="form-group">
            <label for="edit_image">Nouvelle image (facultatif)</label>
            <input type="file" class="form-control-file" id="edit_image" name="image" accept="image/*">
            <small class="form-text text-muted">Laisser vide pour conserver l'image actuelle.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Enregistrer</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Inclusion de jQuery et Bootstrap JS pour les modals et AJAX -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
// Au chargement du document, on charge la liste des repas et on prépare les handlers AJAX
$(document).ready(function() {
    // Fonction pour charger la liste des repas via AJAX (action=list)
    function loadMeals() {
        $.get('admin_meals_action.php', { action: 'list' }, function(data) {
            $('#mealsTable tbody').html(data);
        });
    }
    loadMeals(); // initialisation du tableau

    // Ajout d'un repas via AJAX
    $('#addMealForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('action', 'add');
        $.ajax({
            url: 'admin_meals_action.php',
            type: 'POST',
            data: formData,
            processData: false, 
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#addModal').modal('hide');
                    $('#addMealForm')[0].reset();
                    loadMeals();
                } else {
                    alert(response.message);
                }
            }
        });
    });

    // Lorsque l'utilisateur clique sur "Modifier", on récupère les données du repas et on remplit le formulaire de modification
    $(document).on('click', '.editBtn', function() {
        var id = $(this).data('id');
        $.get('admin_meals_action.php', { action: 'fetch', id: id }, function(response) {
            if (response.status === 'success') {
                $('#edit_id').val(response.meal.id);
                $('#edit_name').val(response.meal.name);
                $('#edit_description').val(response.meal.description);
                $('#edit_price').val(response.meal.price);
                $('#editModal').modal('show');
            } else {
                alert(response.message);
            }
        }, 'json');
    });

    // Soumission du formulaire de modification
    $('#editMealForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('action', 'edit');
        $.ajax({
            url: 'admin_meals_action.php',
            type: 'POST',
            data: formData,
            processData: false, 
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#editModal').modal('hide');
                    $('#editMealForm')[0].reset();
                    loadMeals();
                } else {
                    alert(response.message);
                }
            }
        });
    });

    // Suppression d'un repas
    $(document).on('click', '.deleteBtn', function() {
        if (!confirm('Voulez-vous vraiment supprimer ce repas ?')) return;
        var id = $(this).data('id');
        $.post('admin_meals_action.php', { action: 'delete', id: id }, function(response) {
            if (response.status === 'success') {
                loadMeals();
            } else {
                alert(response.message);
            }
        }, 'json');
    });
});
</script>
</body>
</html>
