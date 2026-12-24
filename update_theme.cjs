const fs = require('fs');
const path = require('path');

const directories = [
    'resources/views/admin',
    'resources/views/student',
    'resources/views/instructor',
    'resources/views/layouts',
    'resources/views/profile',
    'resources/views/courses'
];

function processDirectory(dir) {
    if (!fs.existsSync(dir)) return;
    const files = fs.readdirSync(dir);
    for (const file of files) {
        const fullPath = path.join(dir, file);
        if (fs.statSync(fullPath).isDirectory()) {
            processDirectory(fullPath);
        } else if (fullPath.endsWith('.blade.php') && !fullPath.includes('login.blade.php') && !fullPath.includes('register.blade.php')) {
            processFile(fullPath);
        }
    }
}

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Original replacements
    let newContent = content
        .replace(/bg-white/g, 'bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10')
        .replace(/bg-gray-50/g, 'bg-transparent')
        .replace(/text-gray-900/g, 'text-white')
        .replace(/text-gray-800/g, 'text-white/90')
        .replace(/text-gray-700/g, 'text-white/80')
        .replace(/text-gray-600/g, 'text-white/70')
        .replace(/text-gray-500/g, 'text-white/60')
        .replace(/text-gray-400/g, 'text-white/50')
        .replace(/border-gray-100/g, 'border-white/10')
        .replace(/border-gray-200/g, 'border-white/10')
        .replace(/border-gray-300/g, 'border-white/20');
        
    if (content !== newContent) {
        fs.writeFileSync(filePath, newContent, 'utf8');
        console.log(`Updated: ${filePath}`);
    }
}

directories.forEach(processDirectory);
console.log('Done!');
