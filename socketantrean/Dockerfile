# Gunakan Node.js versi LTS
FROM node:20-alpine

# Tentukan working directory di dalam container
WORKDIR /app

# Salin package.json dan package-lock.json dulu (agar caching lebih efisien)
COPY package*.json ./

# Install dependencies
RUN npm install --production

# Salin semua source code ke container
COPY . .

# Expose port sesuai dengan .env (3001)
EXPOSE 3001

# Jalankan aplikasi
CMD ["node", "src/server.js"]