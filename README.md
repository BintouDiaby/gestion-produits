# Gestion Produits - TP Docker / Kubernetes / CI-CD

Application PHP 8 + MySQL 8 de gestion de produits, conteneurisée et déployée sur Kubernetes.

Login par défaut : `admin` / `password`

## Partie 1 - Docker

### Build des images

```bash
# éditer .env : DOCKERHUB_USER, APP_VERSION, HTTP_PORT...
docker compose build
```

### Test en local

```bash
docker compose up -d
# Application accessible sur http://localhost:${HTTP_PORT} (8080 par défaut)
```

### Publication sur Docker Hub

```bash
docker login
docker compose push
```

Images publiées :
- `docker.io/<DOCKERHUB_USER>/gestion-produits-php:<APP_VERSION>`
- `docker.io/<DOCKERHUB_USER>/gestion-produits-mysql:<APP_VERSION>`

Le port d'écoute externe (`HTTP_PORT`) et la version de l'application (`APP_VERSION`, utilisée comme tag d'image) se paramètrent dans `.env`.

## Partie 2 - Kubernetes

Avant d'appliquer les manifestes, remplacer `DOCKERHUB_USER` et `APP_VERSION` dans
`k8s/03-mysql-deployment.yaml` et `k8s/05-php-deployment.yaml` par les valeurs réelles
(ou utiliser `sed`, voir ci-dessous).

```bash
sed -i "s/DOCKERHUB_USER/<ton_user>/g; s/APP_VERSION/<version>/g" k8s/03-mysql-deployment.yaml k8s/05-php-deployment.yaml

kubectl apply -f k8s/00-namespace.yaml
kubectl apply -f k8s/
```

Vérification :

```bash
kubectl get all -n gestion-produits
kubectl get pvc -n gestion-produits
```

Le service `php-service` est de type `LoadBalancer`. Sur le cluster Kubernetes intégré à Docker
Desktop (mode `kind`), cela nécessite [MetalLB](https://metallb.universe.tf/) pour obtenir une IP
externe (à installer une seule fois sur le cluster) :

```bash
kubectl apply -f https://raw.githubusercontent.com/metallb/metallb/v0.14.8/config/manifests/metallb-native.yaml
kubectl wait --for=condition=ready pod -l app=metallb -n metallb-system --timeout=90s
kubectl apply -f k8s/07-metallb-config.yaml
kubectl get svc php-service -n gestion-produits   # EXTERNAL-IP assignée (ex: 172.22.255.200)
```

Sous Windows, cette IP appartient au réseau Docker interne et n'est pas routée par l'hôte. Pour
tester depuis le poste de travail, utiliser un port-forward :

```bash
kubectl port-forward -n gestion-produits svc/php-service 18080:80
# Application accessible sur http://localhost:18080
```

### Scalabilité

```bash
kubectl scale deployment php -n gestion-produits --replicas=3
kubectl get pods -n gestion-produits -o wide -w
```

Le stockage persistant :
- `mysql-data-pvc` : données MySQL
- `uploads-pvc` : photos produits uploadées, partagée entre les réplicas PHP (un `initContainer`
  copie les images d'exemple embarquées dans l'image vers le volume au premier démarrage).

## Partie 3 - CI/CD

Voir `.github/workflows/ci-cd.yml`.
