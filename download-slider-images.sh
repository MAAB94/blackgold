#!/usr/bin/env bash
# Downloads the hero slider photos from the current blackgoldconsultants.com site
# into public/images/slider/. Run once from the project folder:  bash download-slider-images.sh
cd "$(dirname "$0")"
mkdir -p public/images/slider
BASE="https://blackgoldconsultants.com/wp-content/uploads/slider/cache"
dl() { echo "Downloading $2"; curl -fsSL "$BASE/$1" -o "public/images/slider/$2" || echo "  failed: $1"; }
dl "f54803c4f3c0ef1f56c39bf2006f37a3/pexels-janrune-smenes-reite-3207536.jpg" slide-1-offshore.jpg
dl "26e37fd1fe85b2e0390d453632bce2c6/pexels-janrune-smenes-reite-3197704.jpg" slide-2-drilling.jpg
dl "67fa3346bbaa67fff40ea40c3b3251a8/pexels-pixabay-257700.jpg" slide-3-production.jpg
dl "60e46bdf20720ee2f87281c0a2e474f9/pexels-philipp-silbernagl-962889-scaled.jpg" slide-4-bridge.jpg
dl "a57c46789b662f486058101775205db4/pexels-olga-lioncat-7245366-scaled.jpg" slide-5-construction.jpg
dl "a17bfacc9a75945bdc34971db01de30c/team-people-silhouettes-123085.jpg" slide-6-training.jpg
echo "Done. Refresh http://127.0.0.1:8000"
