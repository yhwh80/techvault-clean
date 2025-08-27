/**
 * Claude WordPress MCP Plugin - Frontend JavaScript
 * Handles frontend interactions and real-time updates
 */

(function($) {
    'use strict';

    var ClaudeMCPFrontend = {
        
        init: function() {
            this.bindEvents();
            this.initComponents();
        },
        
        bindEvents: function() {
            // Real-time content updates
            $(document).on('claude_mcp_content_updated', this.handleContentUpdate);
            
            // Page builder preview updates
            $(document).on('claude_mcp_preview_update', this.handlePreviewUpdate);
            
            // Form submissions
            $('.claude-mcp-form').on('submit', this.handleFormSubmission);
        },
        
        initComponents: function() {
            // Initialize any frontend components
            this.initRealTimeUpdates();
            this.initProgressIndicators();
        },
        
        initRealTimeUpdates: function() {
            // Check if we're in preview mode
            if (this.isPreviewMode()) {
                this.startPreviewPolling();
            }
        },
        
        initProgressIndicators: function() {
            // Initialize progress bars for any ongoing operations
            $('.claude-mcp-progress').each(function() {
                var $progress = $(this);
                var operationId = $progress.data('operation-id');
                
                if (operationId) {
                    ClaudeMCPFrontend.pollOperationStatus(operationId, $progress);
                }
            });
        },
        
        isPreviewMode: function() {
            return $('body').hasClass('claude-mcp-preview') || 
                   window.location.search.indexOf('claude_mcp_preview=1') !== -1;
        },
        
        startPreviewPolling: function() {
            // Poll for preview updates every 2 seconds
            setInterval(function() {
                ClaudeMCPFrontend.checkForPreviewUpdates();
            }, 2000);
        },
        
        checkForPreviewUpdates: function() {
            var lastUpdate = localStorage.getItem('claude_mcp_last_update');
            
            $.ajax({
                url: claudeMcpFrontend.restUrl + 'claude-wp-mcp/v1/preview/status',
                type: 'GET',
                headers: {
                    'X-Claude-API-Key': claudeMcpFrontend.apiKey
                },
                success: function(response) {
                    if (response.last_update && response.last_update !== lastUpdate) {
                        localStorage.setItem('claude_mcp_last_update', response.last_update);
                        ClaudeMCPFrontend.refreshPageContent();
                    }
                },
                error: function() {
                    // Silently handle errors in preview mode
                }
            });
        },
        
        refreshPageContent: function() {
            // Reload specific content areas instead of full page refresh
            $('.claude-mcp-dynamic-content').each(function() {
                var $container = $(this);
                var contentId = $container.data('content-id');
                
                if (contentId) {
                    ClaudeMCPFrontend.loadDynamicContent(contentId, $container);
                }
            });
        },
        
        loadDynamicContent: function(contentId, $container) {
            $.ajax({
                url: claudeMcpFrontend.restUrl + 'claude-wp-mcp/v1/content/' + contentId,
                type: 'GET',
                headers: {
                    'X-Claude-API-Key': claudeMcpFrontend.apiKey
                },
                success: function(response) {
                    if (response.content) {
                        $container.fadeOut(200, function() {
                            $container.html(response.content).fadeIn(200);
                        });
                    }
                },
                error: function() {
                    console.log('Failed to load dynamic content for ID: ' + contentId);
                }
            });
        },
        
        handleContentUpdate: function(event, data) {
            // Handle real-time content updates
            if (data.type === 'page_content') {
                ClaudeMCPFrontend.updatePageContent(data);
            } else if (data.type === 'elementor_widget') {
                ClaudeMCPFrontend.updateElementorWidget(data);
            } else if (data.type === 'woocommerce_product') {
                ClaudeMCPFrontend.updateProductDisplay(data);
            }
        },
        
        updatePageContent: function(data) {
            var $targetElement = $('#' + data.element_id);
            
            if ($targetElement.length) {
                $targetElement.fadeOut(300, function() {
                    $targetElement.html(data.content).fadeIn(300);
                });
            }
        },
        
        updateElementorWidget: function(data) {
            var $widget = $('.elementor-element-' + data.widget_id);
            
            if ($widget.length) {
                // Update specific Elementor widget content
                $widget.find('.elementor-widget-container').html(data.content);
                
                // Trigger Elementor's frontend refresh if available
                if (typeof elementorFrontend !== 'undefined') {
                    elementorFrontend.elementsHandler.runReadyTrigger($widget);
                }
            }
        },
        
        updateProductDisplay: function(data) {
            // Update WooCommerce product information
            var $product = $('.product[data-product-id="' + data.product_id + '"]');
            
            if ($product.length) {
                if (data.price) {
                    $product.find('.price').html(data.price);
                }
                
                if (data.stock_status) {
                    $product.find('.stock').html(data.stock_status);
                }
                
                if (data.description) {
                    $product.find('.woocommerce-product-details__short-description').html(data.description);
                }
            }
        },
        
        handlePreviewUpdate: function(event, data) {
            // Handle live preview updates
            if (data.action === 'refresh_page') {
                location.reload();
            } else if (data.action === 'update_styles') {
                ClaudeMCPFrontend.updateStyles(data.styles);
            } else if (data.action === 'update_content') {
                ClaudeMCPFrontend.updateSpecificContent(data);
            }
        },
        
        updateStyles: function(styles) {
            // Update CSS styles dynamically
            var $customStyles = $('#claude-mcp-custom-styles');
            
            if (!$customStyles.length) {
                $customStyles = $('<style id="claude-mcp-custom-styles"></style>');
                $('head').append($customStyles);
            }
            
            $customStyles.html(styles);
        },
        
        updateSpecificContent: function(data) {
            var selector = data.selector;
            var content = data.content;
            
            $(selector).each(function() {
                var $element = $(this);
                
                if (data.animation === 'fade') {
                    $element.fadeOut(200, function() {
                        $element.html(content).fadeIn(200);
                    });
                } else if (data.animation === 'slide') {
                    $element.slideUp(200, function() {
                        $element.html(content).slideDown(200);
                    });
                } else {
                    $element.html(content);
                }
            });
        },
        
        handleFormSubmission: function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitButton = $form.find('input[type="submit"], button[type="submit"]');
            var originalText = $submitButton.text();
            
            // Disable submit button and show loading
            $submitButton.text('Processing...').prop('disabled', true);
            
            var formData = $form.serializeArray();
            var data = {};
            
            // Convert form data to object
            $.each(formData, function(i, field) {
                data[field.name] = field.value;
            });
            
            // Add action and nonce
            data.action = $form.data('action');
            data.nonce = claudeMcpFrontend.nonce;
            
            $.ajax({
                url: claudeMcpFrontend.ajaxUrl,
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response.success) {
                        ClaudeMCPFrontend.showMessage(response.data.message, 'success');
                        
                        // Reset form if specified
                        if (response.data.reset_form) {
                            $form[0].reset();
                        }
                        
                        // Redirect if specified
                        if (response.data.redirect) {
                            setTimeout(function() {
                                window.location.href = response.data.redirect;
                            }, 1500);
                        }
                    } else {
                        ClaudeMCPFrontend.showMessage(response.data, 'error');
                    }
                },
                error: function() {
                    ClaudeMCPFrontend.showMessage('An error occurred. Please try again.', 'error');
                },
                complete: function() {
                    $submitButton.text(originalText).prop('disabled', false);
                }
            });
        },
        
        pollOperationStatus: function(operationId, $progressContainer) {
            var pollInterval = setInterval(function() {
                $.ajax({
                    url: claudeMcpFrontend.restUrl + 'claude-wp-mcp/v1/operations/' + operationId,
                    type: 'GET',
                    headers: {
                        'X-Claude-API-Key': claudeMcpFrontend.apiKey
                    },
                    success: function(response) {
                        if (response.status) {
                            ClaudeMCPFrontend.updateProgressBar($progressContainer, response);
                            
                            // Stop polling if operation is complete
                            if (response.status === 'completed' || response.status === 'failed') {
                                clearInterval(pollInterval);
                                ClaudeMCPFrontend.handleOperationComplete($progressContainer, response);
                            }
                        }
                    },
                    error: function() {
                        clearInterval(pollInterval);
                        ClaudeMCPFrontend.showMessage('Failed to get operation status.', 'error');
                    }
                });
            }, 1000);
        },
        
        updateProgressBar: function($container, response) {
            var $progressBar = $container.find('.progress-bar');
            var $statusText = $container.find('.status-text');
            
            if ($progressBar.length) {
                var percentage = response.percentage || 0;
                $progressBar.css('width', percentage + '%');
            }
            
            if ($statusText.length && response.status_message) {
                $statusText.text(response.status_message);
            }
        },
        
        handleOperationComplete: function($container, response) {
            if (response.status === 'completed') {
                $container.removeClass('in-progress').addClass('completed');
                ClaudeMCPFrontend.showMessage('Operation completed successfully!', 'success');
            } else if (response.status === 'failed') {
                $container.removeClass('in-progress').addClass('failed');
                ClaudeMCPFrontend.showMessage('Operation failed: ' + (response.error_message || 'Unknown error'), 'error');
            }
        },
        
        showMessage: function(message, type) {
            // Create and show a temporary message
            var messageClass = 'claude-mcp-message ' + (type === 'error' ? 'error' : 'success');
            var $message = $('<div class="' + messageClass + '">' + message + '</div>');
            
            // Remove existing messages
            $('.claude-mcp-message').remove();
            
            // Add message to top of page
            $('body').prepend($message);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $message.fadeOut(function() {
                    $message.remove();
                });
            }, 5000);
            
            // Allow manual dismissal
            $message.on('click', function() {
                $(this).fadeOut(function() {
                    $(this).remove();
                });
            });
        },
        
        // Utility functions
        debounce: function(func, wait, immediate) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                var later = function() {
                    timeout = null;
                    if (!immediate) func.apply(context, args);
                };
                var callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func.apply(context, args);
            };
        },
        
        throttle: function(func, limit) {
            var inThrottle;
            return function() {
                var args = arguments;
                var context = this;
                if (!inThrottle) {
                    func.apply(context, args);
                    inThrottle = true;
                    setTimeout(function() { inThrottle = false; }, limit);
                }
            };
        }
    };
    
    // Initialize when document is ready
    $(document).ready(function() {
        ClaudeMCPFrontend.init();
    });
    
    // Expose to global scope for external access
    window.ClaudeMCPFrontend = ClaudeMCPFrontend;

})(jQuery);