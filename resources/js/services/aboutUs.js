import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getAboutUs = async () => {
  try {
    const response = await axios.get(`${getUrl}/about-us`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getClients = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/clients`, {
      params: { company: companySlug }
    });
  
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getPartners = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/partners`, {
      params: { company: companySlug }
    });

    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getAchievements = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/achievements`, {
      params: { company: companySlug }
    });

    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getDocumentaries = async (tab, page) => {
  try {
    const response = await axios.get(`${getUrl}/about-us/documentaries`, {
      params: { tab, page }
    });

    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
