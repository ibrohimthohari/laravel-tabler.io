import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';
import fs from 'fs';

// Helper function to recursively find all JS files in resources/js/axios
function getAxiosJsFiles(dir) {
    const fileList = [];
    function walk(currentDir) {
        if (!fs.existsSync(currentDir)) return;
        const files = fs.readdirSync(currentDir);
        files.forEach(file => {
            const filePath = path.join(currentDir, file);
            const stat = fs.statSync(filePath);
            if (stat.isDirectory()) {
                walk(filePath);
            } else if (stat.isFile() && file.endsWith('.js')) {
                fileList.push(filePath.replace(/\\/g, '/'));
            }
        });
    }
    walk(dir);
    return fileList;
}

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.scss',
                'resources/js/app.js',
                ...getAxiosJsFiles('resources/js/axios')
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '~bootstrap': path.resolve(__dirname, 'node_modules/bootstrap'),
            '$': 'jQuery',
        }
    }
});
