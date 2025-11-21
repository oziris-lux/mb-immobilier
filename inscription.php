<?php $title="MB IMMOBILIER"; ?> 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title;?></title>
    <link rel="stylesheet" href="inscription.css"> 
    <link rel="stylesheet" href="navar.css">
</head>
<body class="page-iscription">

<?php include 'navbar.php'?>    
    <div class="container">
        <header>
            <h1><i class="fas fa-id-card"></i> FICHE D'IDENTIFICATION DU LOCATAIRE</h1>
        </header>
        
        <!-- ✅ CORRECTION : method="post" ET action="traitement.php" -->
        <form method="post" id="tenantForm" action="traitement.php">
            <!-- Section 1: Informations sur le locataire -->
            <div class="form-section">
                <h2> INFORMATIONS RELATIVES AU LOCATAIRE</h2>
                
                <div class="form-group">
                    <label for="nom" class="required">NOM :</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                
                <div class="form-group">
                    <label for="prenoms" class="required">PRENOMS :</label>
                    <input type="text" id="prenoms" name="prenoms" required>
                </div>
                
                <div class="form-group">
                    <label for="naissance" class="required">DATE ET LIEU DE NAISSANCE :</label>
                    <input type="text" id="naissance" name="naissance" placeholder="JJ/MM/AAAA à [Lieu]" required>
                </div>
                
                <div class="form-group">
                    <label for="nationalite" class="required">NATIONALITE :</label>
                    <input type="text" id="nationalite" name="nationalite" required>
                </div>
                
                <div class="form-group">
                    <label for="piece" class="required">N° DE LA PIECE :</label>
                    <input type="text" id="piece" name="piece" placeholder="Numéro de pièce d'identité" required>
                </div>
                
                <div class="form-group">
                    <label for="profession" class="required">PROFESSION :</label>
                    <input type="text" id="profession" name="profession" required>
                </div>
                
                <div class="form-group">
                    <label for="employeur">EMPLOYEUR :</label>
                    <input type="text" id="employeur" name="employeur">
                </div>
                
                <div class="form-group">
                    <label for="contactEmployeur">CONTACT EMPLOYEUR :</label>
                    <input type="tel" id="contactEmployeur" name="contactEmployeur">
                </div>
                
                <div class="form-group">
                    <label>SITUATION MATRIMONIALE :</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="marie" name="situation" value="marie">
                            <label for="marie">Marié(e)</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="couple" name="situation" value="couple">
                            <label for="couple">En couple</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="seul" name="situation" value="seul">
                            <label for="seul">Seul(e)</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="telephone" class="required">TELEPHONE :</label>
                    <input type="tel" id="telephone" name="telephone" required>
                </div>
                
                <div class="form-group">
                    <label for="email">EMAIL :</label>
                    <input type="email" id="email" name="email">
                </div>
                
                <div class="form-group">
                    <label for="residence">LIEU DE RESIDENCE ACTUELLE :</label>
                    <textarea id="residence" name="residence" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="exBailleur">CONTACT EX-BAILLEUR :</label>
                    <input type="text" id="exBailleur" name="exBailleur">
                </div>
            </div>
            
            <!-- Section 2: Informations sur le conjoint -->
            <div class="form-section">
                <h2><i class="fas fa-users"></i> INFORMATIONS RELATIVES A LA CONJOINTE / AU CONJOINT</h2>
                
                <div class="form-group">
                    <label for="conjoint">CONJOINT(E) :</label>
                    <input type="text" id="conjoint" name="conjoint">
                </div>
                
                <div class="form-group">
                    <label for="contactConjoint">CONTACT CONJOINT(E) :</label>
                    <input type="tel" id="contactConjoint" name="contactConjoint">
                </div>
                
                <h3><i class="fas fa-exclamation-triangle"></i> PERSONNE A CONTACTER EN CAS D'URGENCE : (Mentionner deux contacts de parents proches)</h3>
                
                <div class="emergency-contacts">
                    <h3><i class="fas fa-user-plus"></i> PREMIERE PERSONNE</h3>
                    <div class="form-group">
                        <label for="contact1Nom">NOM :</label>
                        <input type="text" id="contact1Nom" name="contact1Nom">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact1Tel">CONTACT :</label>
                        <input type="tel" id="contact1Tel" name="contact1Tel">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact1Filiation">TYPE DE FILIATION :</label>
                        <input type="text" id="contact1Filiation" name="contact1Filiation" placeholder="ex: Père, Mère, Frère, etc.">
                    </div>
                </div>
                
                <div class="emergency-contacts">
                    <h3><i class="fas fa-user-plus"></i> DEUXIEME PERSONNE</h3>
                    <div class="form-group">
                        <label for="contact2Nom">NOM :</label>
                        <input type="text" id="contact2Nom" name="contact2Nom">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact2Tel">CONTACT :</label>
                        <input type="tel" id="contact2Tel" name="contact2Tel">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact2Filiation">TYPE DE FILIATION :</label>
                        <input type="text" id="contact2Filiation" name="contact2Filiation" placeholder="ex: Père, Mère, Frère, etc.">
                    </div>
                </div>
            </div>
            
            <!-- Section 3: Informations sur le besoin en logement -->
            <div class="form-section">
                <h2><i class="fas fa-house-user"></i> INFORMATIONS RELATIVES AU BESOIN EN LOGEMENT DU LOCATAIRE</h2>
                
                <div class="form-group">
                    <label for="commune">1 - Commune :</label>
                    <input type="text" id="commune" name="commune">
                </div>
                
                <div class="form-group">
                    <label for="quartier">2 - Quartier :</label>
                    <input type="text" id="quartier" name="quartier">
                </div>
                
                <div class="form-group">
                    <label>3 - Types de maison :</label>
                    <div class="house-types">
                        <div class="house-type">
                            <input type="checkbox" id="studio" name="logementType[]" value="studio">
                            <label for="studio">Studio</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="pieces2basses" name="logementType[]" value="pieces2basses">
                            <label for="pieces2basses">2 Pièces basses</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="pieces3basses" name="logementType[]" value="pieces3basses">
                            <label for="pieces3basses">3 Pièces basses</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="pieces4basses" name="logementType[]" value="pieces4basses">
                            <label for="pieces4basses">4 Pièces basses</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="duplex" name="logementType[]" value="duplex">
                            <label for="duplex">Duplex / Triplex</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="studioImmeuble" name="logementType[]" value="studioImmeuble">
                            <label for="studioImmeuble">Studio immeuble</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="pieces2Immeuble" name="logementType[]" value="pieces2Immeuble">
                            <label for="pieces2Immeuble">2 Pièces immeuble</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="pieces3Immeuble" name="logementType[]" value="pieces3Immeuble">
                            <label for="pieces3Immeuble">3 Pièces immeuble</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="pieces4Immeuble" name="logementType[]" value="pieces4Immeuble">
                            <label for="pieces4Immeuble">4 Pièces immeuble</label>
                        </div>
                        <div class="house-type">
                            <input type="checkbox" id="magasin" name="logementType[]" value="magasin">
                            <label for="magasin">Magasin</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="budget">4 - Coût approximatif du logement supportable par le locataire :</label>
                    <input type="number" id="budget" name="budget" placeholder="Montant en FCFA">
                </div>
                
                <div class="form-group">
                    <label for="occupants">NOMBRE DE PERSONNES DEVANT OCCUPER LA MAISON :</label>
                    <input type="number" id="occupants" name="occupants" min="1">
                </div>
            </div>
            
            <div class="form-group">
                <label for="certification">
                    <input type="checkbox" id="certification" name="certification" required>
                    Je certifie sur l'honneur que les informations susmentionnées sont sincères
                </label>
            </div>
            
            <div class="form-group">
                <label for="date" class="required">Bingerville le :</label>
                <input type="date" id="date" name="date" required>
            </div>
            
            <div class="signature-section">
                <div class="signature-field">
                    <label for="signature" class="required">Date de remise des clés</label>
                    <input type="text" id="signature" name="signature" required>
                </div>
            </div>
            
            <!-- ✅ CORRECTION : Bouton avec name="ok" -->
            <button type="submit" name="ok"><i class="fas fa-paper-plane"></i> Soumettre le formulaire</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // ✅ SUPPRESSION DU e.preventDefault() qui bloquait la soumission
        // Définir la date du jour comme valeur par défaut
        document.getElementById('date').valueAsDate = new Date();
    </script>
</body>
</html>