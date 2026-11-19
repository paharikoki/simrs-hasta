/**
 * @license Copyright (c) 2003-2023, CKSource Holding sp. z o.o. All rights reserved.
 * For licensing, see https://ckeditor.com/legal/ckeditor-oss-license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
config.removePlugins = 'easyimage, cloudservices,elementspath';	
config.toolbar = [];	
config.resize_maxWidth = '98%';
config.resize_maxHeight = 400;
config.width = '95%';  
config.height = 90;  

};
