/**
 * Boilerplate pour une page d'administration WordPress avec @wordpress/components
 */
import { render, useState } from '@wordpress/element';
import { Button, TextControl, Panel, PanelBody, PanelRow } from '@wordpress/components';

const MyAdminApp = () => {
    const [ apiKey, setApiKey ] = useState( '' );

    const handleSave = () => {
        alert( 'Sauvegardé : ' + apiKey );
        // Ici, vous appelleriez l'API REST de WordPress pour sauvegarder
    };

    return (
        <div style={{ padding: '20px' }}>
            <h1>Configuration du Plugin (React)</h1>
            <Panel header="Paramètres API">
                <PanelBody title="Connexion" initialOpen={ true }>
                    <PanelRow>
                        <TextControl
                            label="Clé API"
                            value={ apiKey }
                            onChange={ ( val ) => setApiKey( val ) }
                            help="Entrez votre clé API secrète."
                        />
                    </PanelRow>
                    <PanelRow>
                        <Button variant="primary" onClick={ handleSave }>
                            Sauvegarder les modifications
                        </Button>
                    </PanelRow>
                </PanelBody>
            </Panel>
        </div>
    );
};

// Attendre que le DOM soit prêt
document.addEventListener( 'DOMContentLoaded', () => {
    const container = document.getElementById( 'my-plugin-admin-root' );
    if ( container ) {
        render( <MyAdminApp />, container );
    }
} );
