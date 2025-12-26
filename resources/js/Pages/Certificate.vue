<template>
    <div class="certificate-container">
      <div class="certificate" id="certificate-print">
        <div class="certificate-border">
          <!-- Fond décoratif -->
          <div class="certificate-watermark">Agrivision Holding</div>
          
          <!-- En-tête -->
          <div class="certificate-header">
            <img :src="logos" alt="Agrivision Logo" class="logo-img">

            <h2>ATTESTATION DE FORMATION</h2>
            <div class="header-divider"></div>
            <h3>CERTIFICAT D'ACCOMPLISSEMENT</h3>
          </div>
          
          <!-- Corps du certificat -->
          <div class="certificate-body">
            <p class="presentation-text">Le centre de formation</p>
            <h4 class="institute-name">Agrivision Holding Executive Academy</h4>
            <p class="attestation-text">atteste que</p>
            
            <div class="student-info">
              <h5 class="student-name">{{ certificate.studentName }}</h5>
              <p class="participation-text">a participé à la formation intitulée :</p>
              <h6 class="course-title">{{ certificate.courseTitle }}</h6>
            </div>
            
            <div class="details-grid">
              <div class="detail-item">
                <span class="detail-label">Durée :</span>
                <span class="detail-value">{{ certificate.duration }} heures</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Période :</span>
                <span class="detail-value">{{ certificate.trainingPeriod }}</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Score :</span>
                <span class="detail-value">{{ certificate.score }}%</span>
              </div>
            </div>
            
            <div class="signatures">
              <div class="signature">
                <div class="signature-line"></div>
                <p class="signature-name">{{ certificate.directorName }}</p>
                <p class="signature-title">Directeur de Formation</p>
              </div>
              <div class="signature">
                <div class="signature-line"></div>
                <p class="signature-name">{{ certificate.studentName }}</p>
                <p class="signature-title">Participant</p>
              </div>
            </div>
          </div>
          
          <!-- Pied de page -->
          <div class="certificate-footer">
            <p class="certificate-id">Identifiant : {{ certificate.certificateId }}</p>
            <p class="issuance-date">Délivré le : {{ formatDate(certificate.issueDate) }}</p>
          </div>
        </div>
      </div>
      
      <!-- Actions -->
      <div class="certificate-actions">
        <button @click="downloadPDF" class="action-btn">
          <i class="fas fa-file-pdf"></i> Télécharger PDF
        </button>
        <button @click="printCertificate" class="action-btn">
          <i class="fas fa-print"></i> Imprimer
        </button>
      </div>
    </div>
  </template>
  
  <script>
  import html2pdf from 'html2pdf.js';
  import logos from '../../images/logos.jpg';
  export default {
    name: 'InfinityCoachCertificate',
    data() {
      return {
        logos,
        certificate: {
          studentName: 'Edma Da CRUZ',
          courseTitle: 'Développement Personnel Avancé',
          duration: 40,
          trainingPeriod: 'Du 15 janvier au 20 février 2023',
          score: 80,
          issueDate: new Date(),
          certificateId: 'ICL-' + Math.random().toString(36).substr(2, 8).toUpperCase(),
          directorName: 'Sophie Martin'
        }
      }
    },
    methods: {
      formatDate(date) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(date).toLocaleDateString('fr-FR', options);
      },
      downloadPDF() {
        const element = document.getElementById('certificate-print');
        const opt = {
          margin: 0,
          filename: `Attestation_Agrivision_Holding.pdf`,
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: { 
            scale: 2,
            useCORS: true,
            letterRendering: true
          },
          jsPDF: { 
            unit: 'mm', 
            format: 'a4', 
            orientation: 'portrait' 
          }
        };
        
        html2pdf().set(opt).from(element).save();
      },
      printCertificate() {
        window.print();
      }
    }
  }
  </script>
  
  <style scoped>
  .logo-img { 
    max-height: 40px;
    margin-right: 1rem;
  }
  .certificate-container {
    max-width: 800px;
    margin: 20px auto;
    font-family: 'Arial', sans-serif;
  }
  
  .certificate {
    background-color: #fff;
    position: relative;
    box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
    min-height: 700px;
  }
  
  .certificate-border {
    border: 15px solid #f5f5f5;
    padding: 40px;
    height: 100%;
    position: relative;
  }
  
  .certificate-watermark {
    position: absolute;
    font-size: 80px;
    font-weight: bold;
    color: rgba(0, 0, 0, 0.05);
    transform: rotate(-30deg);
    top: 30%;
    left: 10%;
    z-index: 0;
    white-space: nowrap;
  }
  
  .certificate-header {
    text-align: center;
    margin-bottom: 30px;
    position: relative;
    z-index: 1;
  }
  
  .certificate-header h2 {
    color: #2c3e50;
    font-size: 28px;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 2px;
  }
  
  .certificate-header h3 {
    color: #7f8c8d;
    font-size: 20px;
    margin: 10px 0 0;
    font-weight: normal;
  }
  
  .header-divider {
    height: 2px;
    background: linear-gradient(90deg, transparent, #2c3e50, transparent);
    margin: 15px auto;
    width: 50%;
  }
  
  .certificate-body {
    text-align: center;
    padding: 20px 0;
    position: relative;
    z-index: 1;
  }
  
  .presentation-text, .attestation-text, .participation-text {
    font-size: 18px;
    color: #555;
  }
  
  .institute-name {
    font-size: 24px;
    color: #1a5276;
    margin: 10px 0;
    font-weight: bold;
  }
  
  .student-info {
    margin: 30px 0;
  }
  
  .student-name {
    font-size: 28px;
    color: #2c3e50;
    margin: 5px 0;
    padding: 10px 0;
    border-top: 2px solid #2c3e50;
    border-bottom: 2px solid #2c3e50;
    display: inline-block;
  }
  
  .course-title {
    font-size: 22px;
    color: #1a5276;
    margin: 20px 0;
    font-weight: 600;
    padding: 10px;
    background: rgba(26, 82, 118, 0.1);
    display: inline-block;
  }
  
  .details-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin: 30px auto;
  }
  
  .detail-item {
    text-align: center;
  }
  
  .detail-label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #555;
  }
  
  .detail-value {
    font-size: 16px;
    color: #2c3e50;
  }
  
  .signatures {
    display: flex;
    justify-content: space-around;
    margin: 50px 0 30px;
    padding-top: 30px;
    border-top: 1px dashed #ccc;
  }
  
  .signature {
    text-align: center;
    min-width: 200px;
  }
  
  .signature-line {
    border-top: 1px solid #000;
    width: 150px;
    margin: 0 auto 10px;
  }
  
  .signature-name {
    font-weight: bold;
    margin: 5px 0;
  }
  
  .signature-title {
    font-style: italic;
    color: #555;
    margin: 0;
  }
  
  .certificate-footer {
    text-align: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #eee;
  }
  
  .certificate-id, .issuance-date {
    font-size: 14px;
    color: #7f8c8d;
    margin: 5px 0;
  }
  
  .certificate-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
  }
  
  .action-btn {
    padding: 10px 20px;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background 0.3s;
  }
  
  .action-btn:hover {
    background: #1a5276;
  }
  
  @media print {
    .certificate-actions {
      display: none;
    }
    
    .certificate {
      box-shadow: none;
      border: none;
    }
  }
  
  @media (max-width: 768px) {
    .certificate-border {
      padding: 25px;
    }
    
    .certificate-watermark {
      font-size: 60px;
    }
    
    .details-grid {
      flex-direction: column;
      gap: 20px;
    }
    
    .student-name {
      font-size: 24px;
    }
  }
  
  @media (max-width: 480px) {
    .certificate-border {
      padding: 15px;
      border-width: 10px;
    }
    
    .certificate-header h1 {
      font-size: 24px;
    }
    
    .certificate-header h2 {
      font-size: 18px;
    }
    
    .student-name {
      font-size: 20px;
    }
  }
  </style>