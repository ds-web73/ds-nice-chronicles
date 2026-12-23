#!/usr/bin/env python3
"""Génère assets/data/icons.json pour le sélecteur d'icônes du Customizer.

Source : métadonnées de Font Awesome Free 5.15.4 (même version que le CSS du thème).
    npm pack @fortawesome/fontawesome-free@5.15.4 && tar xzf fortawesome-*.tgz
    python3 bin/build-icons.py chemin/vers/package/metadata

Nécessite PyYAML (sudo apt install python3-yaml).
"""
import json
import os
import re
import sys

import yaml

CATEGORIES_FR = {
    'accessibility': 'Accessibilité', 'alert': 'Alertes', 'animals': 'Animaux', 'arrows': 'Flèches',
    'audio-video': 'Audio et vidéo', 'automotive': 'Automobile', 'autumn': 'Automne', 'beverage': 'Boissons',
    'buildings': 'Bâtiments', 'business': 'Entreprise', 'camping': 'Camping', 'charity': 'Solidarité',
    'chat': 'Discussion', 'chess': 'Échecs', 'childhood': 'Enfance', 'clothing': 'Vêtements', 'code': 'Code',
    'communication': 'Communication', 'computers': 'Informatique', 'construction': 'Travaux',
    'currency': 'Devises', 'date-time': 'Date et heure', 'design': 'Design', 'editors': 'Édition de texte',
    'education': 'Éducation', 'emoji': 'Émoticônes', 'energy': 'Énergie', 'files': 'Fichiers',
    'finance': 'Finance', 'fitness': 'Forme', 'food': 'Alimentation', 'fruit-vegetable': 'Fruits et légumes',
    'games': 'Jeux', 'gaming-tabletop': 'Jeux de plateau', 'gender': 'Genres', 'halloween': 'Halloween',
    'hands': 'Mains', 'health': 'Santé', 'holiday': 'Fêtes', 'hotel': 'Hôtellerie', 'household': 'Maison',
    'images': 'Images', 'interfaces': 'Interface', 'logistics': 'Logistique', 'maps': 'Cartes',
    'maritime': 'Maritime', 'marketing': 'Marketing', 'mathematics': 'Mathématiques', 'medical': 'Médical',
    'moving': 'Déménagement', 'music': 'Musique', 'objects': 'Objets', 'payments-shopping': 'Paiement et achats',
    'pharmacy': 'Pharmacie', 'political': 'Politique', 'religion': 'Religion', 'science': 'Sciences',
    'science-fiction': 'Science-fiction', 'security': 'Sécurité', 'shapes': 'Formes', 'shopping': 'Commerce',
    'social': 'Social', 'spinners': 'Chargement', 'sports': 'Sports', 'spring': 'Printemps', 'status': 'État',
    'summer': 'Été', 'toggle': 'Interrupteurs', 'travel': 'Voyage', 'users-people': 'Personnes',
    'vehicles': 'Véhicules', 'weather': 'Météo', 'winter': 'Hiver', 'writing': 'Écriture',
}

# Mots-clés français ajoutés à la recherche (nom de l'icône -> termes).
FR_TERMS = {
    'phone': 'téléphone appel', 'phone-alt': 'téléphone appel', 'mobile-alt': 'portable smartphone téléphone',
    'envelope': 'mail courriel email lettre', 'envelope-open': 'mail courriel', 'paper-plane': 'envoi envoyer avion papier',
    'home': 'maison accueil', 'building': 'immeuble bâtiment bureau', 'store': 'magasin boutique commerce',
    'store-alt': 'magasin boutique', 'shopping-cart': 'panier achat', 'shopping-bag': 'sac achat',
    'map-marker-alt': 'adresse lieu localisation carte', 'map-marker': 'adresse lieu', 'map': 'carte plan',
    'clock': 'horaire heure', 'calendar': 'calendrier agenda date', 'calendar-alt': 'calendrier agenda date',
    'user': 'utilisateur personne profil', 'users': 'équipe personnes groupe', 'user-tie': 'professionnel conseiller',
    'handshake': 'partenariat accord confiance poignée', 'star': 'étoile qualité avis favori',
    'heart': 'cœur coeur amour favori', 'thumbs-up': 'pouce approuver satisfaction', 'gem': 'diamant qualité premium',
    'rocket': 'fusée rapide lancement', 'bolt': 'éclair électricité rapide énergie', 'plug': 'prise électricité',
    'lightbulb': 'ampoule idée lumière', 'leaf': 'feuille nature écologie', 'seedling': 'pousse plante écologie',
    'recycle': 'recyclage écologie', 'solar-panel': 'panneau solaire énergie', 'charging-station': 'borne recharge électrique',
    'tools': 'outils réparation', 'wrench': 'clé outil réparation', 'hammer': 'marteau travaux', 'hard-hat': 'casque chantier travaux',
    'paint-roller': 'peinture rouleau', 'paint-brush': 'pinceau peinture', 'truck': 'camion livraison', 'shipping-fast': 'livraison rapide',
    'car': 'voiture auto', 'bicycle': 'vélo', 'shield-alt': 'bouclier sécurité protection garantie',
    'lock': 'cadenas sécurité verrou', 'key': 'clé accès', 'check': 'coche validé', 'check-circle': 'validé ok coche',
    'award': 'récompense prix médaille', 'trophy': 'trophée coupe victoire', 'medal': 'médaille',
    'certificate': 'certificat label garantie', 'euro-sign': 'euro prix tarif argent', 'coins': 'pièces argent',
    'money-bill-wave': 'billet argent', 'credit-card': 'carte bancaire paiement', 'tag': 'étiquette prix promo',
    'tags': 'étiquettes prix', 'percent': 'pourcentage promo remise', 'gift': 'cadeau', 'signal': 'signal réseau progression',
    'chart-line': 'graphique courbe croissance', 'chart-bar': 'graphique statistiques', 'search': 'loupe recherche',
    'cog': 'réglage engrenage paramètre', 'cogs': 'engrenages mécanique', 'laptop': 'ordinateur portable',
    'desktop': 'ordinateur écran', 'code': 'code développement', 'globe': 'monde internet web',
    'wifi': 'wifi réseau internet', 'camera': 'appareil photo', 'image': 'photo image', 'video': 'vidéo caméra',
    'music': 'musique note', 'compact-disc': 'disque cd vinyle', 'headphones': 'casque audio écouteurs',
    'microphone': 'micro', 'guitar': 'guitare', 'record-vinyl': 'vinyle disque', 'book': 'livre', 'book-open': 'livre lecture',
    'graduation-cap': 'diplôme formation école', 'pen': 'stylo écriture', 'pencil-alt': 'crayon écriture',
    'comment': 'commentaire bulle message', 'comments': 'discussion messages', 'comment-dots': 'message discussion',
    'info-circle': 'information', 'question-circle': 'question aide', 'exclamation-triangle': 'attention alerte danger',
    'utensils': 'couverts restaurant repas', 'coffee': 'café', 'wine-glass-alt': 'vin verre', 'beer': 'bière',
    'pizza-slice': 'pizza', 'birthday-cake': 'gâteau anniversaire', 'bread-slice': 'pain boulangerie',
    'cut': 'ciseaux coiffure', 'spa': 'bien-être spa', 'dumbbell': 'haltère sport musculation', 'running': 'course sport',
    'stethoscope': 'médecin santé', 'medkit': 'trousse secours santé', 'tooth': 'dent dentiste', 'paw': 'patte animal',
    'dog': 'chien', 'cat': 'chat', 'tree': 'arbre', 'sun': 'soleil', 'cloud': 'nuage', 'snowflake': 'neige flocon froid',
    'fire': 'feu flamme', 'tint': 'goutte eau', 'water': 'eau', 'plane': 'avion voyage', 'suitcase': 'valise voyage',
    'bed': 'lit hôtel chambre', 'key': 'clé', 'calendar-check': 'rendez-vous réservation', 'clipboard-list': 'liste devis',
    'file-alt': 'document fichier', 'file-invoice': 'facture devis', 'print': 'imprimer imprimante',
    'balance-scale': 'balance justice droit', 'gavel': 'marteau juge droit', 'language': 'langue traduction',
    'smile': 'sourire satisfait', 'baby': 'bébé', 'child': 'enfant', 'thermometer-half': 'thermomètre température',
    'fan': 'ventilateur climatisation', 'shower': 'douche plomberie', 'faucet': 'robinet plomberie', 'toolbox': 'boîte à outils',
}


def main(meta_dir, out_path):
    icons = yaml.safe_load(open(os.path.join(meta_dir, 'icons.yml'), encoding='utf-8'))
    cats = yaml.safe_load(open(os.path.join(meta_dir, 'categories.yml'), encoding='utf-8'))

    icon_cats = {}
    for cid, cat in cats.items():
        for name in cat.get('icons', []):
            icon_cats.setdefault(name, []).append(cid)

    items = []
    for name, data in sorted(icons.items()):
        terms = data.get('search', {}).get('terms') or []
        terms = ' '.join(str(t) for t in terms)
        for style in data['styles']:
            if style not in ('solid', 'regular', 'brands'):
                continue
            item_cats = list(icon_cats.get(name, []))
            if style == 'brands':
                item_cats.append('brands')
            items.append({
                'c': f'{style} fa-{name}',
                'l': re.sub(r'(?i)wordpress', 'WordPress', str(data.get('label', name))),
                # Theme Check requires the "WordPress" spelling, even in data files.
                's': f"{name.replace('-', ' ')} {terms} {FR_TERMS.get(name, '')}".strip().lower().replace('wordpress', 'WordPress'),
                'k': item_cats,
            })

    categories = [{'id': 'brands', 'l': 'Marques et réseaux sociaux'}]
    categories += sorted(({'id': k, 'l': CATEGORIES_FR.get(k, v['label'])} for k, v in cats.items()), key=lambda c: c['l'])

    os.makedirs(os.path.dirname(out_path), exist_ok=True)
    with open(out_path, 'w', encoding='utf-8') as f:
        json.dump({'version': '5.15.4', 'categories': categories, 'icons': items}, f, ensure_ascii=False, separators=(',', ':'))
    print(f'{len(items)} icônes, {len(categories)} catégories -> {out_path}')


if __name__ == '__main__':
    if len(sys.argv) < 2:
        sys.exit(__doc__)
    root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    main(sys.argv[1], os.path.join(root, 'assets', 'data', 'icons.json'))
