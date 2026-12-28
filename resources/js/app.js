import './bootstrap';
import Alpine from 'alpinejs';
window.optimizeResumePdf = async bytes => {
    const { PDFDocument } = await import('pdf-lib');
    const pdf = await PDFDocument.load(bytes, {updateMetadata: false});
    if (pdf.getForm().getFields().length) throw new Error('Interactive PDF forms are not supported. Export a regular PDF first.');
    return pdf.save({useObjectStreams: true, addDefaultPage: false});
};

window.loadFormnexaPdf = () => (window.FormnexaPdf
    ? Promise.resolve(window.FormnexaPdf)
    : import('./pdf-tools').then(() => window.FormnexaPdf));

window.Alpine = Alpine;
Alpine.start();
