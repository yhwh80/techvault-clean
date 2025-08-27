/**
 * WordPress MCP Bridge - JavaScript Support
 * Provides client-side functions for MCP integration
 */

class MCPBridge {
    constructor() {
        this.ajaxUrl = mcp_bridge_ajax.ajax_url;
        this.nonce = mcp_bridge_ajax.nonce;
    }
    
    /**
     * Create page from HTML via AJAX
     */
    async createPageFromHTML(pageId, htmlContent) {
        return this.makeRequest('create_page', {
            page_id: pageId,
            html_content: htmlContent
        });
    }
    
    /**
     * Inject custom CSS
     */
    async injectCSS(cssContent, handle = 'mcp-custom-css') {
        return this.makeRequest('inject_css', {
            css_content: cssContent,
            handle: handle
        });
    }
    
    /**
     * Create WooCommerce product
     */
    async createProduct(productData) {
        return this.makeRequest('create_product', productData);
    }
    
    /**
     * Make AJAX request to WordPress
     */
    async makeRequest(action, data) {
        const formData = new FormData();
        formData.append('action', 'mcp_bridge_action');
        formData.append('mcp_action', action);
        formData.append('data', JSON.stringify(data));
        formData.append('nonce', this.nonce);
        
        try {
            const response = await fetch(this.ajaxUrl, {
                method: 'POST',
                body: formData
            });
            
            return await response.json();
        } catch (error) {
            console.error('MCP Bridge request failed:', error);
            return { error: error.message };
        }
    }
    
    /**
     * Live preview functionality
     */
    enableLivePreview(containerId = 'mcp-live-preview') {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        // Create live preview iframe
        const iframe = document.createElement('iframe');
        iframe.style.width = '100%';
        iframe.style.height = '600px';
        iframe.style.border = '1px solid #ccc';
        iframe.src = window.location.href;
        
        container.appendChild(iframe);
        
        return iframe;
    }
    
    /**
     * Real-time CSS injection for live editing
     */
    injectLiveCSS(css) {
        let style = document.getElementById('mcp-live-css');
        if (!style) {
            style = document.createElement('style');
            style.id = 'mcp-live-css';
            document.head.appendChild(style);
        }
        style.textContent = css;
    }
    
    /**
     * HTML to Elementor structure preview
     */
    previewElementorStructure(html) {
        // Parse HTML and show what Elementor sections would be created
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        const sections = [];
        
        // Find hero sections
        doc.querySelectorAll('.hero, section[class*="hero"]').forEach((hero, index) => {
            sections.push({
                type: 'hero',
                index: index,
                content: hero.textContent.trim().substring(0, 100) + '...',
                element: hero
            });
        });
        
        // Find product sections  
        doc.querySelectorAll('.products, section[class*="product"]').forEach((products, index) => {
            sections.push({
                type: 'products',
                index: index,
                content: products.textContent.trim().substring(0, 100) + '...',
                element: products
            });
        });
        
        return sections;
    }
}

// Initialize MCP Bridge when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.mcpBridge = new MCPBridge();
    
    // Add visual indicators for MCP-ready elements
    document.querySelectorAll('.hero, .products, .features').forEach(element => {
        element.style.position = 'relative';
        
        const indicator = document.createElement('div');
        indicator.innerHTML = '🤖 MCP Ready';
        indicator.style.cssText = `
            position: absolute;
            top: 10px;
            right: 10px;
            background: #667eea;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            z-index: 1000;
            opacity: 0.8;
        `;
        
        element.appendChild(indicator);
        
        // Add click handler for instant editing
        element.addEventListener('click', function(e) {
            if (e.altKey) { // Alt + click for instant edit
                e.preventDefault();
                const html = this.outerHTML;
                console.log('MCP Bridge: Section HTML', html);
                
                // Show edit modal or trigger MCP action
                window.mcpBridge.previewElementorStructure(html);
            }
        });
    });
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = MCPBridge;
}