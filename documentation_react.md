# Documentation: @wordpress/components (L'approche moderne)

La bibliothèque `@wordpress/components` est le standard officiel pour le développement d'interfaces d'administration WordPress modernes. Elle utilise React et permet une cohérence visuelle parfaite avec l'éditeur de blocs (Gutenberg).

## Avantages
- **Natif** : Inclus dans le cœur de WordPress.
- **Moderne** : Basé sur React, idéal pour des interfaces dynamiques et réactives.
- **Cohérent** : Vos pages d'administration ressembleront exactement au reste de WordPress.

## Composants Clés

### 1. Button
Utilisé pour les actions de l'utilisateur.
- **Props communes** : `variant` (primary, secondary, tertiary, link), `onClick`, `isDestructive`, `isBusy`.
- **Exemple** : `<Button variant="primary">Sauvegarder</Button>`

### 2. TextControl
Utilisé pour la saisie de texte simple.
- **Props communes** : `label`, `value`, `onChange`, `help`, `type`.
- **Exemple** : `<TextControl label="Nom du site" value={ name } onChange={ setName } />`

### 3. CheckboxControl
Utilisé pour les options binaires (on/off).
- **Props communes** : `label`, `help`, `checked`, `onChange`.
- **Exemple** : `<CheckboxControl label="Activer le mode sombre" checked={ isDark } onChange={ setIsDark } />`

## Utilisation
Pour utiliser ces composants en dehors de l'éditeur de blocs, vous devez :
1. Enregistrer une page d'administration en PHP.
2. Charger les scripts nécessaires (`wp-components`, `wp-element`, `wp-i18n`).
3. Rendre votre application React dans un conteneur HTML sur votre page d'administration.
