class OfflineManager {
    constructor() {
        this.db = null;
        this.init();
    }

    async init() {
        this.db = await this.openDatabase();
        this.setupEventListeners();
    }

    openDatabase() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open('bnm-offline', 1);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);

            request.onupgradeneeded = (event) => {
                const db = event.target.result;

                // Store pour les ressources téléchargées
                if (!db.objectStoreNames.contains('resources')) {
                    const resourceStore = db.createObjectStore('resources', { keyPath: 'id' });
                    resourceStore.createIndex('module_id', 'module_id', { unique: false });
                    resourceStore.createIndex('type', 'type', { unique: false });
                }

                // Store pour les annotations en attente
                if (!db.objectStoreNames.contains('pending-annotations')) {
                    db.createObjectStore('pending-annotations', {
                        keyPath: 'id',
                        autoIncrement: true
                    });
                }

                // Store pour les favoris
                if (!db.objectStoreNames.contains('favorites')) {
                    db.createObjectStore('favorites', { keyPath: 'resource_id' });
                }
            };
        });
    }

    setupEventListeners() {
        window.addEventListener('online', () => {
            this.syncPendingData();
            this.showNotification('Connexion rétablie', 'Synchronisation en cours...');
        });

        window.addEventListener('offline', () => {
            this.showNotification('Mode hors-ligne', 'Les données seront synchronisées à la reconnexion');
        });
    }

    async cacheResource(resourceId, fileBlob) {
        const tx = this.db.transaction('resources', 'readwrite');
        const store = tx.objectStore('resources');

        await store.put({
            id: resourceId,
            data: fileBlob,
            cached_at: new Date().toISOString(),
            synced: false
        });

        return tx.complete;
    }

    async getCachedResource(resourceId) {
        const tx = this.db.transaction('resources', 'readonly');
        const store = tx.objectStore('resources');
        return store.get(resourceId);
    }

    async saveAnnotation(annotation) {
        if (navigator.onLine) {
            // En ligne : envoi direct
            try {
                const response = await fetch(`/api/resources/${annotation.resource_id}/annotate`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(annotation)
                });
                return response.json();
            } catch (error) {
                // Fallback offline si l'API échoue
                return this.queueAnnotation(annotation);
            }
        } else {
            // Hors ligne : mise en file d'attente
            return this.queueAnnotation(annotation);
        }
    }

    async queueAnnotation(annotation) {
        const tx = this.db.transaction('pending-annotations', 'readwrite');
        const store = tx.objectStore('pending-annotations');

        const id = await store.add({
            ...annotation,
            created_at: new Date().toISOString(),
            synced: false
        });

        // Enregistrer pour sync background
        if ('sync' in navigator.serviceWorker) {
            navigator.serviceWorker.ready.then(registration => {
                registration.sync.register('sync-annotations');
            });
        }

        return { id, queued: true };
    }

    async syncPendingData() {
        const tx = this.db.transaction('pending-annotations', 'readonly');
        const store = tx.objectStore('pending-annotations');
        const pending = await store.getAll();

        for (const annotation of pending) {
            try {
                await fetch(`/api/resources/${annotation.resource_id}/annotate`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(annotation)
                });

                // Supprimer après sync réussi
                const deleteTx = this.db.transaction('pending-annotations', 'readwrite');
                await deleteTx.objectStore('pending-annotations').delete(annotation.id);
            } catch (error) {
                console.error('Sync failed:', error);
            }
        }
    }

    async searchOffline(query) {
        const tx = this.db.transaction('resources', 'readonly');
        const store = tx.objectStore('resources');
        const allResources = await store.getAll();

        return allResources.filter(r =>
            r.titre?.toLowerCase().includes(query.toLowerCase()) ||
            r.description?.toLowerCase().includes(query.toLowerCase()) ||
            r.tags?.some(tag => tag.toLowerCase().includes(query.toLowerCase()))
        );
    }

    showNotification(title, body) {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(title, { body, icon: '/icons/icon-192x192.png' });
        }
    }
}

// Initialisation
const offlineManager = new OfflineManager();

// Exposer globalement pour les vues Blade
window.OfflineManager = OfflineManager;
window.offlineManager = offlineManager;